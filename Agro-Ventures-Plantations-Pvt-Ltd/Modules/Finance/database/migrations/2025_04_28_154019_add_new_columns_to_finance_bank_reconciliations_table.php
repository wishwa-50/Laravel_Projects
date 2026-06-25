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
        Schema::table('finance_bank_reconciliations', function (Blueprint $table) {
            $table->decimal('ledger_balance',15,2)->after('bank_account_id')->nullable();
            $table->decimal('previous_reconcilied',15,2)->after('difference')->nullable();
            $table->date('from_date')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_bank_reconciliations', function (Blueprint $table) {
            $table->dropColumn('ledger_balance');
            $table->dropColumn('previous_reconcilied');
            $table->date('from_date')->change();
        });
    }
};
