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
        Schema::create('stocks', function (Blueprint $table) {
            $table->id();
            $table->date('aquisition_date');
            $table->date('stock_end_date')->nullable();
            $table->integer('quantity_of_itens');
            $table->integer('remaining_itens');
            $table->integer('min_itens')->default(10);
            $table->double('aquisition_value')->nullable();
            $table->double('estimated_profit')->nullable();
            $table->double('obtained_value')->default(0)->nullable();
            $table->text('description', 300)->nullable();
            $table->boolean('finished')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
