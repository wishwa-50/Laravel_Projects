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
        Schema::dropIfExists('finance_payment_returns');

        Schema::create('finance_payment_returns', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->unsignedBigInteger('bank_id');
            $table->unsignedBigInteger('gl_id');
            $table->enum('type', ['OTP', 'SPP', 'SAP']);
            $table->integer('reference_no');
            $table->integer('ref_no');
            $table->string('reason');
            $table->decimal('amount', 15, 2);
            $table->date('return_date');
            $table->unsignedBigInteger('created_by');
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->foreign('bank_id')->references('id')->on('banks');
            $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_payment_returns');
    }
};
