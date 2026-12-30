<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proje_surec_tarihleri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proje_id')->constrained('proje_ekle')->cascadeOnDelete();
            $table->string('surec');
            $table->timestamp('tarih');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proje_surec_tarihleri');
    }
};
