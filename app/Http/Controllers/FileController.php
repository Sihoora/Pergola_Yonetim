<?php

namespace App\Http\Controllers;

use App\Enums\DosyaTuru;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FileController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'extensions:dwg,pdf,png,jpg,jpeg,doc,docx,xlsx,txt', 'max:8192'],
            'proje_id' => ['required', 'integer', 'exists:proje_ekle,id'],
            'file_type' => ['required', Rule::enum(DosyaTuru::class)],
        ]);

        $dosya = $request->file('file');

        File::create([
            'proje_id' => $request->integer('proje_id'),
            'file_type' => $request->input('file_type'),
            'file_path' => $dosya->store('files'),
            'file_name' => $dosya->getClientOriginalName(),
        ]);

        return back()->with('success', 'Dosya başarıyla yüklendi.');
    }

    public function download(File $dosya)
    {
        return $dosya->indir();
    }

    public function preview(File $dosya)
    {
        return $dosya->onizle();
    }

    public function delete(File $dosya)
    {
        $dosya->delete();

        return back()->with('success', 'Dosya başarıyla silindi.');
    }
}
