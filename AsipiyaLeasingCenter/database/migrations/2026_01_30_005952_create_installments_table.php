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
        Schema::create('installments', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->unsignedBigInteger('customer_loan_id');

            // Installment details
            $table->string('no', 45)->nullable();
            $table->string('type', 45)->nullable()->comment('installment, document charge');
            $table->timestamp('due_date')->nullable();
            $table->timestamp('collection_date')->nullable();
            $table->timestamp('penalty_date')->nullable();

            // Amount fields
            $table->double('capital_amount', 15, 2)->nullable();
            $table->double('interest_amount', 15, 2)->nullable();
            $table->double('installment_amount', 15, 2)->nullable();
            $table->double('penalty_amount', 15, 2)->nullable();
            $table->double('saving_amount', 15, 2)->nullable();
            $table->double('additional_charges_amount', 15, 2)->nullable();
            $table->double('total_amount', 15, 2)->nullable();

            // Payment tracking
            $table->double('paid_total', 15, 2)->nullable();

            // Balance fields
            $table->double('addtional_charge_balance', 15, 2)->nullable();
            $table->double('panalty_balance', 15, 2)->nullable();
            $table->double('saving_balance', 15, 2)->nullable();
            $table->double('interest_balance', 15, 2)->nullable();
            $table->double('capital_balance', 15, 2)->nullable();
            $table->double('total_balance', 15, 2)->nullable();

            // Status fields
            $table->string('status', 45)->nullable();
            $table->string('panalty_status', 45)->nullable();
            $table->string('panalty_mode', 45)->nullable();
            $table->timestamp('last_panalty_date')->nullable();
            $table->integer('panalty_count')->nullable();

            // Additional tracking
            $table->double('ontime_payment_precentage', 5, 2)->nullable();
            $table->integer('arears_day_count_on_settlement')->nullable();

            // Branch foreign key
            $table->unsignedBigInteger('branch_id');

            // Timestamps and soft deletes
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('installments');
    }
};
