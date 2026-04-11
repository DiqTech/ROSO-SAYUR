<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prediksis', function (Blueprint $table) {
            $table->double('permintaan_qty')->default(0)->after('produk_id');
            $table->double('penjualan_qty')->default(0)->after('permintaan_qty');
        });
    }

    public function down(): void
    {
        Schema::table('prediksis', function (Blueprint $table) {
            $table->dropColumn(['permintaan_qty', 'penjualan_qty']);
        });
    }
};
