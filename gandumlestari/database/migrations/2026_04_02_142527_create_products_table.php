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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Kolom nama produk
            $table->text('description')->nullable(); // Kolom deskripsi (boleh kosong)
            $table->integer('price'); // Kolom harga jual
            $table->integer('purchase_price')->default(0); // Harga Modal/Beli
            $table->integer('stock'); // Kolom jumlah stok
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
