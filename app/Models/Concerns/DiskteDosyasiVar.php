<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

trait DiskteDosyasiVar
{
    protected static function bootDiskteDosyasiVar(): void
    {
        // Kayıt silinince diskteki dosya da silinsin
        static::deleted(fn (self $dosya) => Storage::delete($dosya->file_path));
    }

    public function indir(): StreamedResponse
    {
        abort_unless(Storage::exists($this->file_path), 404, 'Dosya bulunamadı.');

        return Storage::download($this->file_path, $this->file_name);
    }

    /**
     * Tarayıcıda güvenle açılabilen türleri gösterir, diğerlerini indirir.
     */
    public function onizle(): StreamedResponse
    {
        abort_unless(Storage::exists($this->file_path), 404, 'Dosya bulunamadı.');

        $acilabilir = ['application/pdf', 'image/png', 'image/jpeg', 'text/plain'];

        if (! in_array(Storage::mimeType($this->file_path), $acilabilir, true)) {
            return $this->indir();
        }

        return Storage::response($this->file_path, $this->file_name, ['X-Content-Type-Options' => 'nosniff']);
    }
}
