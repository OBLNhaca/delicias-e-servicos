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
        Schema::create('product_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->references('id')->on('products')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('stock_id')->references('id')->on('stocks')->onDelete('cascade')->onUpdate('cascade');
            $table->integer('quantity');
            $table->integer('remaining_quantity');
            $table->double('purchase_unitary_price');
            $table->double('sale_unitary_price');
            $table->double('maximium_discount')->default(0)->nullable();
            $table->string('unity_of_measuring', 7)->default('unidade');
            $table->date('expire_date')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_stock');
    }
};
