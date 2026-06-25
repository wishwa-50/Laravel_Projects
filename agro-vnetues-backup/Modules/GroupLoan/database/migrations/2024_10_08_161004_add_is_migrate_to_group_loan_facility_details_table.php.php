<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('group_loan_facility_details', function (Blueprint $table) {
            $table->boolean('is_migrate')->default(0);
        });
        DB::table('group_loan_facility_details')
        ->update([
            'is_migrate' => DB::raw('IF(sync_status = 1, 1, 0)')
        ]);

        Schema::table('group_loan_payments', function (Blueprint $table) {
            $table->boolean('is_migrate')->default(0);
        });
        DB::table('group_loan_payments')
        ->update([
            'is_migrate' => DB::raw('IF(sync_status = 1, 1, 0)')
        ]);

        Schema::table('payment_transaction_summaries', function (Blueprint $table) {
            $table->boolean('is_migrate')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_loan_facility_details', function (Blueprint $table) {
            $table->dropColumn('is_migrate');
        });
        Schema::table('group_loan_payments', function (Blueprint $table) {
            $table->dropColumn('is_migrate');
        });
        Schema::table('payment_transaction_summaries', function (Blueprint $table) {
            $table->dropColumn('is_migrate');
        });
    }
};
