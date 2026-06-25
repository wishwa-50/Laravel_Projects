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
        // 1. Rename the main table
        Schema::rename('customer_leasing_loan', 'customer_leasing');

        // 2. Rename foreign key columns in dependent tables
        Schema::table('leasing_vehicle', function (Blueprint $table) {
            $table->renameColumn('customer_leasing_loan_id', 'customer_leasing_id');
        });

        Schema::table('leasing_guarantor', function (Blueprint $table) {
            $table->renameColumn('customer_leasing_loan_id', 'customer_leasing_id');
        });

        Schema::table('customer_leasing_loan_has_cr_docs', function (Blueprint $table) {
            $table->renameColumn('customer_leasing_loan_id', 'customer_leasing_id');
        });

        Schema::table('pdc_security', function (Blueprint $table) {
            $table->renameColumn('customer_leasing_loan_id', 'customer_leasing_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pdc_security', function (Blueprint $table) {
            $table->renameColumn('customer_leasing_id', 'customer_leasing_loan_id');
        });

        Schema::table('customer_leasing_loan_has_cr_docs', function (Blueprint $table) {
            $table->renameColumn('customer_leasing_id', 'customer_leasing_loan_id');
        });

        Schema::table('leasing_guarantor', function (Blueprint $table) {
            $table->renameColumn('customer_leasing_id', 'customer_leasing_loan_id');
        });

        Schema::table('leasing_vehicle', function (Blueprint $table) {
            $table->renameColumn('customer_leasing_id', 'customer_leasing_loan_id');
        });

        Schema::rename('customer_leasing', 'customer_leasing_loan');
    }
};
