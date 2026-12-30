<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uruns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proje_id')->constrained('proje_ekle')->cascadeOnDelete();
            $table->string('urun_name');
            $table->string('en');
            $table->string('boy');
            $table->string('ral_kodu')->nullable();
            $table->string('kumas_cinsi')->nullable();
            $table->string('kumas_profil_ral')->nullable();
            $table->string('led_model')->nullable();
            $table->string('motor_model')->nullable();
            $table->string('kumanda')->nullable();
            $table->string('flans')->nullable();
            $table->string('arka_celik')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uruns');
    }
};
