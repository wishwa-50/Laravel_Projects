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
        Schema::table('group_loan_payments', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_register_id')->nullable()->after('reference_no');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
        });
        Schema::table('business_loan_payments', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_register_id')->nullable()->after('reference_no');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
        });

        Schema::table('leasing_payments', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_register_id')->nullable()->after('reference_no');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
        });
        Schema::table('personal_loan_payments', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_register_id')->nullable()->after('reference_no');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
        });

        Schema::table('group_loan_charges', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_register_id')->nullable()->after('reference_no');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
        });
        Schema::table('business_loan_facility_charges', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_register_id')->nullable()->after('reference_no');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
        });
        Schema::table('personal_loan_facility_charges', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_register_id')->nullable()->after('reference_no');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
        });

        Schema::table('leasing_facility_charges', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_register_id')->nullable()->after('reference_no');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
        });

        Schema::table('product_has_charges', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_register_id')->nullable()->after('amount');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
        });

        Schema::table('pawning_payments', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_register_id')->nullable()->after('loan_id');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
        });

        Schema::table('pawning_loans', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_register_id')->nullable()->after('is_approved');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
        });

        Schema::table('cash_in_banks', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_register_id')->nullable()->after('ref_no');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
        });

        Schema::table('cheque_banks', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_register_id')->nullable()->after('ref_no');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
        });


        Schema::table('saving_account_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_register_id')->nullable()->after('ref_no');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_loan_payments', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropColumn('cash_register_id');
        });
        Schema::table('business_loan_payments', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropColumn('cash_register_id');
        });

        Schema::table('leasing_payments', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropColumn('cash_register_id');
        });

        Schema::table('personal_loan_payments', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropColumn('cash_register_id');
        });

        Schema::table('group_loan_charges', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropColumn('cash_register_id');
        });

        Schema::table('business_loan_facility_charges', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropColumn('cash_register_id');
        });

        Schema::table('personal_loan_facility_charges', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropColumn('cash_register_id');
        });

        Schema::table('leasing_facility_charges', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropColumn('cash_register_id');
        });

        Schema::table('product_has_charges', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropColumn('cash_register_id');
        });

        Schema::table('pawning_payments', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropColumn('cash_register_id');
        });

        Schema::table('cash_in_banks', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropColumn('cash_register_id');
        });

        Schema::table('cheque_banks', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropColumn('cash_register_id');
        });

        Schema::table('pawning_loans', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropColumn('cash_register_id');
        });

        Schema::table('saving_account_transactions', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropColumn('cash_register_id');
        });

    }
};
