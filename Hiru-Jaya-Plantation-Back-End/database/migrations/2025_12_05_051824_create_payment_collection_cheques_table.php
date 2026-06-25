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
        Schema::create('payment_collection_cheques', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payment_id')->nullable();
                $table->foreign('payment_id')->references('id')->on('proposal_charge_histories')->onDelete('cascade');
            $table->unsignedBigInteger('bank_id');
                $table->foreign('bank_id')->references('id')->on('banks');
            $table->string('cheque_number');
            $table->date('cheque_date');
            $table->decimal('amount', 15, 2);
            $table->unsignedBigInteger('cash_register_id');
                $table->foreign('cash_register_id')->references('id')->on('cash_registers');
            $table->boolean('status')->default(0);
            $table->boolean('is_banked')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_collection_cheques');
    }
};
