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
        Schema::table('personal_loan_payment_transaction_summeries', function (Blueprint $table) {
            $table->unsignedBigInteger('receipt_no_id')->nullable()->after('facility_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personal_loan_payment_transaction_summeries', function (Blueprint $table) {
            $table->dropColumn('receipt_no_id');
        });
    }
};
