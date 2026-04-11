<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->integer('qty_unit')->nullable()->comment('Jumlah unit/dus');
            $table->integer('qty_remaining')->default(0)->comment('Sisa eceran/satuan kecil');
        });
    }

    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropColumn(['qty_unit', 'qty_remaining']);
        });
    }
};
