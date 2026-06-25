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
        Schema::create('temp_loan_request_has_conditions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->unsignedBigInteger('temp_loan_request_id');
            $table->foreign('temp_loan_request_id')->references('id')->on('temp_loan_requests');
            $table->unsignedBigInteger('condition_id');
            $table->foreign('condition_id')->references('id')->on('article_conditions');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temp_loan_request_has_conditions');
    }
};
