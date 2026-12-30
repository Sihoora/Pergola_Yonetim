<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('proje_ekle', function (Blueprint $table) {
            $table->string('surec')->default('Yeni Proje');
        });
    }

    public function down(): void
    {
        Schema::table('proje_ekle', function (Blueprint $table) {
            $table->dropColumn('surec');
        });
    }
};
