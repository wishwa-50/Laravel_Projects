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
        Schema::create('finance_product_stock_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_stock_id');
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->unsignedBigInteger('gl_id')->nullable();
            $table->unsignedBigInteger('product_id')->nullable();
            $table->tinyInteger('type')->comment('1-GRN, 2-GRT, 3-GTN, 4-STA, 5-INV')->nullable();
            $table->unsignedBigInteger('type_id')->nullable();
            $table->integer('qty');
            $table->integer('remaining_qty');
            $table->unsignedBigInteger('update_by');
            $table->foreign('product_stock_id')->references('id')->on('finance_product_stocks');
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->foreign('supplier_id')->references('id')->on('finance_suppliers');
            $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->foreign('product_id')->references('id')->on('finance_products');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_product_stock_histories');
    }
};
