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
        Schema::table('group_loan_facility_details', function (Blueprint $table) {
            $table->string('reschedule_f_code')->nullable();
            $table->enum('facility_status', ['pending', 'pending-cancel', 'reject-cancel', 'canceled', 'activated', 'matured', 'settled', 'write-off','rescheduled'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_loan_facility_details', function (Blueprint $table) {

        });
    }
};
