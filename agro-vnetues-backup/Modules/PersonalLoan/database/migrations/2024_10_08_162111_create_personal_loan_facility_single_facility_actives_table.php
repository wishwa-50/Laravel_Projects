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
        Schema::create('personal_loan_facility_single_facility_actives', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id')->nullable();
            $table->enum('payment_type', ['cash', 'banked', 'fund_transfer']);
            $table->string('reference');
            $table->foreign('bank_id')->references('id')->on('banks');
            $table->unsignedBigInteger('bank_id')->nullable();
            $table->foreign('detail_id')->references('id')->on('bank_accounts');
            $table->unsignedBigInteger('active_by')->nullable();
            $table->foreign('active_by')->references('id')->on('users');
            $table->unsignedBigInteger('detail_id')->nullable();
            $table->foreign('facility_id', 'fk_facility_id')->references('id')->on('personal_loan_facility_details');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personal_loan_facility_single_facility_actives');
    }
};
