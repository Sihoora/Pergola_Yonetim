<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('uruns', function (Blueprint $table) {
            $table->string('led_dizilim')->nullable();
            $table->string('led_adet')->nullable();
            $table->string('led_alici')->nullable();
            $table->string('kompozit_ral')->nullable();
            $table->string('arka_celik_not')->nullable();
            $table->string('tasiyici_celik_ayak')->nullable();
            $table->string('celik_ayak_model')->nullable();
            $table->string('tasiyici_celik_not')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('uruns', function (Blueprint $table) {
            $table->dropColumn([
                'led_dizilim',
                'led_adet',
                'led_alici',
                'kompozit_ral',
                'arka_celik_not',
                'tasiyici_celik_ayak',
                'celik_ayak_model',
                'tasiyici_celik_not',
            ]);
        });
    }
};
