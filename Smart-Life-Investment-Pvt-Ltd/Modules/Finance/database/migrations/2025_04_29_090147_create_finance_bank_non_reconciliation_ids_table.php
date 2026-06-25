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
        Schema::create('finance_bank_non_reconciliation_ids', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reconciliation_id');
            $table->unsignedBigInteger('gl_transaction_id');
            $table->foreign('reconciliation_id')->references('id')->on('finance_bank_reconciliations');
            $table->foreign('gl_transaction_id')->references('id')->on('finance_gl_transactions');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_bank_non_reconciliation_ids');
    }
};
