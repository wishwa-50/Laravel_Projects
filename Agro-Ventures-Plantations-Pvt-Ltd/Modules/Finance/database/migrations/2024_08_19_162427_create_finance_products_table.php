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
        Schema::create('finance_products', function (Blueprint $table) {
            $table->id();
            $table->string('product_name', 100);
            $table->string('product_code', 100)->unique();
            $table->integer('product_type');
            $table->decimal('cost_amount', 15, 2);
            $table->decimal('sales_amount', 15, 2)->nullable(true);
            $table->integer('minimum_qty')->nullable(true);
            $table->string('unit_type', 15)->nullable(true);
            $table->integer('created_by')->unsigned()->nullable(true);
            $table->integer('updated_by')->nullable(true);
            $table->integer('deleted_by')->nullable(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_products');
    }
};
