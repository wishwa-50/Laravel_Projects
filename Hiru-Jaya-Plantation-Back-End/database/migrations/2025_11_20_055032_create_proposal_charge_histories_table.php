<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('proposal_charge_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('charge_id');
                $table->foreign('charge_id')
                    ->references('id')
                    ->on('proposal_has_charges')
                    ->onDelete('cascade');

            $table->decimal('amount_paid', 15, 2);
            $table->date('payment_date');
            $table->enum('payment_method', ['cash', 'transfer', 'cheque'])->default('cash');

            $table->unsignedBigInteger('bank_id')->nullable();
                $table->foreign('bank_id')
                      ->references('id')
                      ->on('banks')
                      ->onDelete('cascade');

            $table->string('cheque_number')->nullable();
            $table->date('cheque_date')->nullable();

            $table->unsignedInteger('installment_number')->nullable();
            $table->enum('status', ['pending', 'partial', 'paid'])->default('pending');
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('cash_register_id');
                $table->foreign('cash_register_id')
                      ->references('id')
                      ->on('cash_registers')
                      ->onDelete('cascade');
            $table->unsignedBigInteger(column: 'user_id');
                $table->foreign('user_id')
                      ->references('id')
                      ->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposal_charge_histories');
    }
};
