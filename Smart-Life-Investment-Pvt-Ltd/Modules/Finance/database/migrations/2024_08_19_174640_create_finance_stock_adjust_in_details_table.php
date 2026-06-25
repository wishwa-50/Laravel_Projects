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
        Schema::create('finance_stock_adjust_in_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('stock_adjust_in_id');
            $table->unsignedBigInteger('item_id');
            $table->integer('qty');
            $table->decimal('amount', 15, 2);
            $table->string('serial_no', 20)->nullable(true);
            $table->foreign('stock_adjust_in_id')->references('id')->on('finance_stock_adjust_in_header');
            $table->foreign('item_id')->references('id')->on('finance_products');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_stock_adjust_in_details');
    }
};
