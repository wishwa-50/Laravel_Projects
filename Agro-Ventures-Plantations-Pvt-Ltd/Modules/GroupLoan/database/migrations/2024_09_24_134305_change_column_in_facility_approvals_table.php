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
        Schema::table('facility_approvals', function (Blueprint $table) {
            $table->enum('approved_status', ['pending', 'loan-verification', 'call-center', 'pm-approve', 'hoo-approve', 'bm-approve', 'write-off-approve', 'rm-approve' ,'default-writeoff-approve', 'reject'])->nullable()->change();
        });

        Schema::table('group_loan_facility_details', function (Blueprint $table) {
            $table->enum('facility_status', ['pending', 'pending-cancel', 'reject-cancel', 'canceled', 'activated', 'matured', 'settled', 'write-off', 'rejected'])->default('pending')->change();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
