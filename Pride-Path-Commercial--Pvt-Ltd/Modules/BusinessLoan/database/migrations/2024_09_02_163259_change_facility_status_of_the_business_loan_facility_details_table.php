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
        Schema::table('business_loan_facility_details', function (Blueprint $table) {
            $table->enum('facility_status', ['pending', 'pending-cancel', 'reject-cancel', 'canceled', 'activated', 'matured', 'settled', 'write-off', 'rescheduled'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_loan_facility_details', function (Blueprint $table) {});
    }
};
