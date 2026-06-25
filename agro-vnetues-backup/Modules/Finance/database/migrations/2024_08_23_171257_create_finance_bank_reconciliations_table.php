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
        Schema::create('finance_bank_reconciliations', function (Blueprint $table) {
            $table->id();
            $table->date('from_date')->nullable();
            $table->date('to_date');
            $table->unsignedBigInteger('bank_id');
            $table->unsignedBigInteger('bank_account_id');
            $table->decimal('system_bank_balance',15,2);
            $table->decimal('statement_balance',15,2);
            $table->decimal('difference',15,2);
            $table->foreign('bank_id')->references('id')->on('banks');
            $table->foreign('bank_account_id')->references('id')->on('bank_accounts');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_bank_reconciliations');
    }
};
