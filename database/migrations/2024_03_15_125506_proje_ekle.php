<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proje_ekle', function (Blueprint $table) {
            $table->id();
            $table->string('proje_kodu'); // sıra - yıl - 00
            $table->string('proje_adi');
            $table->string('musteri');
            $table->date('teslim_tarihi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proje_ekle');
    }
};
