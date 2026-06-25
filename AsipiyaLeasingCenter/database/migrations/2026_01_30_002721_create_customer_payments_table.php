<?php

use App\Models\Center;
use App\Models\Route;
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
        Schema::create('customer_payments', function (Blueprint $table) {
            $table->id();

            // Payment details
            $table->string('date_time', 45)->nullable();
            $table->string('repayment_option', 45)->nullable()->comment('individual payments, bulk payments, mobile payment');
            $table->string('payment_type', 45)->nullable()->comment('cash, bank deposite / transfer, cheque');
            $table->string('collected_account', 95)->nullable()->comment('cash, hnb bank, collector - janith, cashier - nuwan');

            // Cheque details
            $table->string('cheque_no', 45)->nullable();
            $table->string('name_on_the_cheque', 95)->nullable();
            $table->timestamp('cheque_date')->nullable();
            $table->string('cheque_type', 45)->nullable()->comment('crossed, bearer');
            $table->text('cheque_receipt_image_path')->nullable();

            // Payment amounts
            $table->double('payble_installment_amount', 15, 2)->nullable();
            $table->double('paid_for_loan', 15, 2)->nullable();
            $table->double('paid_for_saving', 15, 2)->nullable();
            $table->double('total_paid_amount', 15, 2)->nullable();
            $table->double('paid_other_charges', 15, 2)->nullable();
            $table->double('paid_panalty', 15, 2)->nullable();
            $table->double('paid_interest', 15, 2)->nullable();
            $table->double('paid_capital', 15, 2)->nullable();
            $table->double('paid_payble_saving', 15, 2)->nullable();
            $table->double('paid_seperate_saving', 15, 2)->nullable();
            $table->double('paid_recovery', 15, 2)->nullable();

            // Balance after payment
            $table->double('total_othercharges_balance_after', 15, 2)->nullable();
            $table->double('total_panalty_after', 15, 2)->nullable();
            $table->double('total_interest_balance_after', 15, 2)->nullable();
            $table->double('total_capital_balance_after', 15, 2)->nullable();
            $table->double('total_payble_saving_balance_after', 15, 2)->nullable();
            $table->double('total_paid_saving_balance_after', 15, 2)->nullable();
            $table->double('total_recovery_balance_after', 15, 2)->nullable();
            $table->double('total_pending_balance_after', 15, 2)->nullable();
            $table->double('total_arears_balance_after_pay', 15, 2)->nullable();

            // Payment status details
            $table->double('arears_paid_amount', 15, 2)->nullable();
            $table->double('normal_paid_amount', 15, 2)->nullable();
            $table->double('over_paid_amount', 15, 2)->nullable();
            $table->string('paid_status_type', 45)->nullable()->comment('under paid, over paid, normal payment');
            $table->string('payment_processed_status', 45)->nullable();

            // Reversal details
            $table->string('payment_reversal_status', 45)->nullable();
            $table->text('payment_reversal_reason')->nullable();
            $table->timestamp('payment_reversal_date_time')->nullable();

            // Additional fields
            $table->text('image_filepath')->nullable();

            $table->foreignIdFor(Center::class);
            $table->foreignIdFor(Route::class);

            $table->unsignedBigInteger('company_user_id');
            $table->unsignedBigInteger('payment_reversal_userid')->nullable();

            // Custom created_at (as string in original schema)
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_payments');
    }
};
