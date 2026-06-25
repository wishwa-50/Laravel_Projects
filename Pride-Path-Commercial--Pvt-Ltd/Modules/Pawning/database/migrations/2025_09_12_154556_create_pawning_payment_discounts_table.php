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
        Schema::create('pawning_payment_discounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_id');
            $table->double('discount_amount', 15, 2);
            $table->double('interest_discount_amount', 15, 2)->default(0)->nullable();
            $table->double('od_discount_amount', 15, 2)->default(0)->nullable();
            $table->enum('status',['pending','approved','rejected'])->default('pending');
            $table->dateTime('created_date');
            $table->integer('created_user_id');
            $table->char('discount_status', 5);
            $table->longText('remark');
            $table->longText('approved_remark')->nullable();
            $table->integer('approved_user')->nullable();
            $table->integer('reject_user')->nullable();
            $table->foreign('loan_id')->references('id')->on('pawning_loans');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pawning_payment_discounts');
    }
};
