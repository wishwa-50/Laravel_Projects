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
        Schema::table('finance_petty_cash_reimbursement_details', function (Blueprint $table) {
            $table->dropForeign('finance_petty_cash_reimbursement_details_petty_cash_id_foreign');
            $table->foreign('petty_cash_id', 'fk_petty_cash')->references('id')->on('finance_petty_cash_headers');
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
