<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('proje_id')->nullable()->after('order_code')->constrained('proje_ekle')->nullOnDelete();
            $table->string('status')->default('Talep Oluşturuldu')->change();
        });

        if (! Schema::hasColumn('order_notes', 'status')) {
            Schema::table('order_notes', function (Blueprint $table) {
                $table->string('status')->nullable()->after('checked');
            });
        }

        Schema::table('companies', function (Blueprint $table) {
            $table->string('phone')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('proje_id');
            $table->string('status')->default('Sipariş Verildi')->change();
        });

        Schema::table('order_notes', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
