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
        Schema::create('loan_charges_has_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('charges_type_id');
            $table->foreign('charges_type_id')->references('id')->on('loan_charges_types');
            $table->unsignedBigInteger('main_product_id');
            $table->foreign('main_product_id')->references('id')->on('main_products');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_charges_has_products');
    }
};
