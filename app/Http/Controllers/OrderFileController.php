<?php

namespace App\Http\Controllers;

use App\Enums\SiparisDosyaTuru;
use App\Models\Order;
use App\Models\OrderFile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderFileController extends Controller
{
    public function upload(Request $request, Order $order)
    {
        $request->validate([
            'file' => ['required', 'file', 'extensions:pdf,png,jpg,jpeg,doc,docx,xlsx,txt', 'max:8192'],
            'file_type' => ['required', Rule::enum(SiparisDosyaTuru::class)],
        ]);

        $dosya = $request->file('file');

        $order->order_files()->create([
            'file_type' => $request->input('file_type'),
            'file_path' => $dosya->store('order_files'),
            'file_name' => $dosya->getClientOriginalName(),
        ]);

        return back()->with('success', 'Dosya başarıyla yüklendi.');
    }

    public function download(OrderFile $dosya)
    {
        return $dosya->indir();
    }

    public function preview(OrderFile $dosya)
    {
        return $dosya->onizle();
    }

    public function delete(OrderFile $dosya)
    {
        $dosya->delete();

        return back()->with('success', 'Dosya başarıyla silindi.');
    }
}
