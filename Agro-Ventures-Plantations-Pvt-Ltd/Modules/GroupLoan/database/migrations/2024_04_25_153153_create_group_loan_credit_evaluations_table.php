<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('group_loan_credit_evaluations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->string('business_place_name')->nullable();
            $table->string('business_contact_no')->nullable();
            $table->string('business_address')->nullable();
            $table->unsignedBigInteger('business_category_id')->nullable();
            $table->foreign('business_category_id')->references('id')->on('business_categories');
            $table->float('duration_of_business')->default(0);
            $table->float('net_salary', 11, 2)->nullable();
            $table->float('profit_of_business', 11, 2)->default(0);
            $table->float('other_income_total', 11, 2)->nullable();
            $table->float('total_income', 11, 2)->nullable();
            $table->float('family_expenses', 11, 2)->nullable();
            $table->float('total_expenses', 11, 2)->nullable();
            $table->float('total_credit_card', 11, 2)->nullable();
            $table->float('total_existing_loan', 11, 2)->nullable();
            $table->float('total_monthly_income', 11, 2)->nullable();
            $table->float('total_monthly_expenses', 11, 2)->nullable();
            $table->float('net_cash_in_hand', 11, 2)->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users');
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->foreign('deleted_by')->references('id')->on('users');
            $table->unsignedBigInteger('facility_code_id')->nullable();
            $table->foreign('facility_code_id')->references('id')->on('group_loan_loan_codes');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_loan_credit_evaluations');
    }
};
