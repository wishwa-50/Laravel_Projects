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
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();

            // Loan Settings
            $table->string('loan_disbursement_policy')->nullable();
            $table->boolean('payment_backdate_status')->default(false);
            $table->integer('payment_backdate_max_days')->default(0);
            $table->integer('maximum_loans_for_customer')->default(1);

            // First Installment Limits
            $table->integer('first_installment_max_daily')->nullable();
            $table->integer('first_installment_max_weekly')->nullable();
            $table->integer('first_installment_max_monthly')->nullable();

            // Transaction Modifications
            $table->json('collector_account_transaction_mods')->nullable();
            $table->json('cashier_account_transaction_mods')->nullable();

            // Collection Status Per Day
            $table->boolean('collection_status_monday')->default(false);
            $table->boolean('collection_status_tuesday')->default(false);
            $table->boolean('collection_status_wednesday')->default(false);
            $table->boolean('collection_status_thursday')->default(false);
            $table->boolean('collection_status_friday')->default(false);
            $table->boolean('collection_status_saturday')->default(false);
            $table->boolean('collection_status_sunday')->default(false);

            // Customer Number Format
            $table->string('customer_no_format_type')->nullable();
            $table->string('customer_no_format_separator')->nullable();
            $table->string('customer_no_format')->nullable();
            $table->boolean('customer_no_format_auto_no')->default(false);

            // Loan Number Format
            $table->string('loan_no_format_type')->nullable();
            $table->string('loan_no_format_separator')->nullable();
            $table->string('loan_no_format')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};
