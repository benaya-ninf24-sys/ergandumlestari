<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('qty_per_unit')->default(1); // Berapa PCS dalam 1 unit (dus/box/dll)
            $table->string('unit_name')->default('Dus'); // Nama unit (Dus, Box, Karton, dll)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['qty_per_unit', 'unit_name']);
        });
    }
};
