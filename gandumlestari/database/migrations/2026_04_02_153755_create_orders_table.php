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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->date('date');
            $table->foreignId('customer_id')->constrained('customers');
            $table->string('warehouse')->default('Toko');
            $table->foreignId('sales_id')->nullable()->constrained('sales');
            $table->string('status')->default('Belum Dikirim');
            $table->string('reference_number')->nullable();
            $table->string('branch')->default('Pusat');
            $table->text('billing_address')->nullable();
            $table->text('shipping_address')->nullable();
            $table->string('currency')->default('Rupiah');
            $table->boolean('has_tax')->default(false);
            $table->boolean('is_tax_included')->default(false);
            
            $table->integer('sub_total')->default(0);
            $table->integer('discount_total')->default(0);
            $table->integer('tax_total')->default(0);
            $table->integer('price_before_tax')->default(0);
            $table->integer('price_including_tax')->default(0);
            $table->integer('grand_total')->default(0);
            $table->integer('total_profit')->default(0); // Laba Kotor (Grand Total - Total HPP)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
