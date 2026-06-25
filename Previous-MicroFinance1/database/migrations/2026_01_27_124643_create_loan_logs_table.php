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
        Schema::create('loan_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_loan_id');
            $table->timestamp('date_time')->nullable();
            $table->string('type', 45)->nullable();
            $table->unsignedBigInteger('type_id')->nullable();
            $table->string('description', 255)->nullable();
            
            $table->double('amount', 15, 2)->nullable();
            $table->double('paid_other_charges', 15, 2)->nullable();
            $table->double('paid_panalty', 15, 2)->nullable();
            $table->double('paid_interest', 15, 2)->nullable();
            $table->double('paid_capital', 15, 2)->nullable();
            $table->double('paid_saving', 15, 2)->nullable();
            $table->double('paid_recovery', 15, 2)->nullable();
            
            $table->double('other_charge_balance', 15, 2)->nullable();
            $table->double('penalty_balance', 15, 2)->nullable();
            $table->double('interest_balance', 15, 2)->nullable();
            $table->double('capital_balance', 15, 2)->nullable();
            $table->double('pending_saving_balance', 15, 2)->nullable();
            $table->double('collected_saving_balance', 15, 2)->nullable();
            $table->double('total_pending_balance', 15, 2)->nullable();
            
            $table->text('note')->nullable();
            
            $table->timestamps();
            $table->softDeletes();

            // Foreign Key
            $table->foreign('customer_loan_id')->references('id')->on('customer_loans')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_logs');
    }
};
