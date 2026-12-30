<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proje_ekle', function (Blueprint $table) {
            $table->string('durum')->default('ÜRETİMİ DEVAM EDEN PROJELER');
        });
    }

    public function down(): void
    {
        Schema::table('proje_ekle', function (Blueprint $table) {
            $table->dropColumn('durum');
        });
    }
};
