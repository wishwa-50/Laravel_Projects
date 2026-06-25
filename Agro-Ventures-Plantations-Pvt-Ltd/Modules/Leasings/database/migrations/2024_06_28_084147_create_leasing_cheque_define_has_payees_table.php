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
        Schema::create('leasing_cheque_define_has_payees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cheque_defines_id');
            $table->foreign('cheque_defines_id')->references('id')->on('leasing_cheque_defines');
            $table->string('payee_name');
            $table->string('nic_br_no');
            $table->unsignedBigInteger('bank_id');
            $table->foreign('bank_id')->references('id')->on('banks');
            $table->string('account_number')->nullable();
            $table->string('instruction');
            $table->float('payment_amount',11,2);
            $table->float('total_amount',11,2);
            $table->float('balance_amount',11,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_cheque_define_has_payees');
    }
};
