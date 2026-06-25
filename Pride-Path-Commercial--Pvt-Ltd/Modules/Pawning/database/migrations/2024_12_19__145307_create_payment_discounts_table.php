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
        Schema::create('payment_discounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_id');
            $table->double('discount_amount', 10, 2);
            $table->dateTime('created_date');
            $table->integer('created_user_id');
            $table->char('discount_status', 5);
            $table->longText('remark');
            $table->timestamps();

            $table->foreign('loan_id')->references('id')->on('pawning_loans');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_discounts');
    }
};
