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
        Schema::create('cash_collections', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cash_register_id');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
            $table->double('installment_payments')->default(0.0);
            $table->double('full_payments')->default(0.0);
            $table->double('total_collection')->storedAs('installment_payments + full_payments');
            $table->double('total_cash_in_hand')->default(0.0)->comment('cashier_delimitations_total');
            $table->double('excess_cash')->default(0.0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_collections');
    }
};
