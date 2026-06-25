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
        Schema::create('finance_cutomer_receipt_other_charge_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('receipt_id');
            $table->foreign('receipt_id', 'fk_customer_receipt')->references('id')->on('finance_customer_receipts');
            $table->unsignedBigInteger('other_charge_id');
            $table->foreign('other_charge_id', 'fk_other_charge')->references('id')->on('finance_other_charges');
            $table->decimal('amount', 15, 2);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_cutomer_receipt_other_charge_details');
    }
};
