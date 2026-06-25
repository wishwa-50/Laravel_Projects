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
        Schema::create('pawning_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_id');
            $table->double('payment_amount', 10, 2);
            $table->dateTime('created_date');
            $table->integer('created_user_id');
            $table->integer('payment_status')->default(1)->comment('0-cancel,1-active,2-pending');
            $table->longText('remark');
            $table->string('cancel_reason')->nullable();
            $table->integer('cancel_approved_user')->nullable();
            $table->integer('cancel_user')->nullable();
            $table->string('cancel_approved_user_comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pawning_payments');
    }
};
