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
        Schema::table('pawning_loan_transactions', function (Blueprint $table) {
            $table->float('over_payments')->default(0)->after('receipt_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pawning_loan_transactions', function (Blueprint $table) {
            $table->dropColumn('over_payments');
        });
    }
};
