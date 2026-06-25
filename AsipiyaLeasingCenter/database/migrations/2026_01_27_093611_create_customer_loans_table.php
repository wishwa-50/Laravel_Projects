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
        Schema::create('customer_loans', function (Blueprint $table) {
            $table->id();
            $table->string('loan_no', 45)->nullable();
            $table->string('loan_type', 45)->nullable();
            $table->string('created_date_time', 45)->nullable();
            $table->timestamp('approval_end_date_time')->nullable();
            $table->timestamp('disbursed_date_time')->nullable();
            //this coloumn auto applied using created at and creatd by
            // $table->unsignedBigInteger('created_user')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->unsignedBigInteger('disbursed_user')->nullable();

            // Foreign Key Columns
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('route_id');
            $table->unsignedBigInteger('center_id')->nullable();
            $table->unsignedBigInteger('groups_id')->nullable();
            $table->unsignedBigInteger('product_id');

            // Rest of Data Columns
            $table->string('product_code', 45)->nullable();
            $table->string('interest_method', 45)->nullable();
            $table->string('loan_period_type', 45)->nullable();
            $table->integer('loan_period')->nullable();
            $table->string('interest_period_type', 45)->nullable();
            $table->integer('interest_period')->nullable();
            $table->decimal('interest_rate', 5, 2)->nullable();
            $table->string('collection_period_type', 45)->nullable();
            $table->integer('collection_duration')->nullable();
            $table->string('collection_date_type', 45)->nullable();
            $table->string('panelty_active_status', 20)->nullable();
            $table->string('panelty_method', 45)->nullable();
            $table->decimal('panelty_rate', 5, 2)->nullable();
            $table->string('panelty_apply_type', 45)->nullable();
            $table->integer('panelty_start_after_days')->nullable();
            $table->decimal('total_additional_charge', 15, 2)->nullable();
            $table->string('recovery_account_status', 20)->nullable();
            $table->string('saving_acount_status', 20)->nullable();
            $table->string('saving_amount_type', 45)->nullable();
            $table->string('saving_collection_type', 45)->nullable();
            $table->decimal('saving_amount', 15, 2)->nullable();
            $table->decimal('saving_account_monthly_interest', 5, 2)->nullable();
            $table->decimal('saving_amount_on_every_installments', 15, 2)->nullable();
            $table->decimal('loan_amount', 15, 2)->nullable();
            $table->decimal('interest_amount', 15, 2)->nullable();
            $table->decimal('total_loan_amount', 15, 2)->nullable();
            $table->decimal('other_charges_total', 15, 2)->nullable();
            $table->decimal('other_charges_on_disburse', 15, 2)->nullable();
            $table->decimal('other_charges_on_first_installment', 15, 2)->nullable();
            $table->decimal('other_charges_on_every_installments', 15, 2)->nullable();
            $table->decimal('other_charges_additional_added', 15, 2)->nullable();
            $table->decimal('disburse_amount', 15, 2)->nullable();
            $table->decimal('installment_amount', 15, 2)->nullable();
            $table->decimal('total_panalty_amount', 15, 2)->nullable();
            $table->decimal('total_paid_amount', 15, 2)->nullable();
            $table->decimal('capital_balance', 15, 2)->nullable();
            $table->decimal('interest_balance', 15, 2)->nullable();
            $table->decimal('total_loan_balance', 15, 2)->nullable();
            $table->decimal('panalty_balance', 15, 2)->nullable();
            $table->decimal('other_charges_balance', 15, 2)->nullable();
            $table->decimal('additional_charges_balance', 15, 2)->nullable();
            $table->decimal('collectable_savings_balance', 15, 2)->nullable();
            $table->decimal('total_balance', 15, 2)->nullable();
            $table->string('loan_status', 20)->nullable();
            $table->unsignedBigInteger('lending_officer_id')->nullable();
            $table->unsignedBigInteger('recovery_officer_id')->nullable();
            $table->integer('branch_id')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Foreign Key Constraints
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreign('route_id')->references('id')->on('routes');
            $table->foreign('center_id')->references('id')->on('centers');
            $table->foreign('groups_id')->references('id')->on('groups');
            $table->foreign('product_id')->references('id')->on('products');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_loans');
    }
};
