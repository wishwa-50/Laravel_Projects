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
        Schema::table('personal_loan_facility_details', function (Blueprint $table) {
            $table->unsignedBigInteger('period_id')->after('product_id')->nullable();
            $table->foreign('period_id')->references('id')->on('loan_periods');
            $table->enum('facility_status', ['pending', 'pending-cancel', 'reject-cancel', 'canceled', 'activated', 'matured', 'settled', 'write-off', 'rejected'])->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personal_loan_facility_details', function (Blueprint $table) {

        });
    }
};
