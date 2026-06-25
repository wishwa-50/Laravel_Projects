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
        Schema::table('personal_loan_payment_transaction_summeries', function (Blueprint $table) {
            $table->decimal('line_default_balance', 15, 2)->default(0);
            $table->decimal('line_compulsory_saving_balance', 15, 2)->default(0);
            $table->decimal('line_interest_balance', 15, 2)->default(0);
            $table->decimal('line_capital_balance', 15, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personal_loan_payment_transaction_summeries', function (Blueprint $table) {
            $table->dropColumn('line_default_balance');
            $table->dropColumn('line_compulsory_saving_balance');
            $table->dropColumn('line_interest_balance');
            $table->dropColumn('line_capital_balance');
        });
    }
};
