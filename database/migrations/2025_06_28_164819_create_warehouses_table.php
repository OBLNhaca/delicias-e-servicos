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
        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();

            // Crie a coluna product_id primeiro
            $table->unsignedBigInteger('product_id');

            // Depois, adicione a foreign key
            $table->foreign('product_id')->references('id')->on('products');

            $table->integer('quantity');
            $table->string('note');
            $table->boolean('confirmed');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouses');
    }
};
