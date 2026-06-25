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
        Schema::create('temp_loan_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->string('nic');
            $table->unsignedBigInteger('product_id');
            $table->float('interest');
            $table->integer('period');
            $table->unsignedBigInteger('type_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('sub_category_id');
            $table->float('gross_Weight');
            $table->float('net_Weight');
            $table->integer('qty');
            $table->unsignedBigInteger('actual_ct_of_gold');
            $table->unsignedBigInteger('densimeter_ct_of_gold');
            $table->float('max_value');
            $table->longText('remarks');
            $table->unsignedBigInteger('created_user_id')->nullable();
            $table->timestamps();

            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreign('product_id')->references('id')->on('products');
            $table->foreign('type_id')->references('id')->on('pawning_types');
            $table->foreign('category_id')->references('id')->on('pawning_categories');
            $table->foreign('sub_category_id')->references('id')->on('pawning_sub_categories');
            $table->foreign('actual_ct_of_gold')->references('id')->on('pawning_k_ts');
            $table->foreign('densimeter_ct_of_gold')->references('id')->on('pawning_k_ts');
            $table->foreign('created_user_id')->references('id')->on('users');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temp_loan_requests');
    }
};

