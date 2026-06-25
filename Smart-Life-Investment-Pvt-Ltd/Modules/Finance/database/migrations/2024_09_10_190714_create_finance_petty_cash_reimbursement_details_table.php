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
        Schema::create('finance_petty_cash_reimbursement_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reimburse_header_id');
            $table->unsignedBigInteger('petty_cash_id');
            $table->string('voucher_no')->nullable();
            $table->decimal('amount',15,2);
            $table->foreign('reimburse_header_id', 'fk_reimburse_header')->references('id')->on('finance_petty_cash_reimbursement_headers');
            $table->foreign('petty_cash_id')->references('id')->on('finance_petty_cash');
            $table->timestamps();
            $table->softDeletes();
        });
    }
    



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_petty_cash_reimbursement_details');
    }
};
