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
        Schema::table('orders', function (Blueprint $table) {
            // Cek apakah kolom sudah ada - jika belum tambahkan
            $columns = Schema::getColumnListing('orders');
            
            if (!in_array('price_before_tax', $columns)) {
                $table->integer('price_before_tax')->default(0)->after('tax_total');
            }
            if (!in_array('price_including_tax', $columns)) {
                $table->integer('price_including_tax')->default(0)->after('price_before_tax');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['price_before_tax', 'price_including_tax']);
        });
    }
};
