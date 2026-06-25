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
        Schema::create('finance_other_receipt_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('receipt_id');
            $table->foreign('receipt_id')->references('id')->on('finance_other_receipt');
            $table->unsignedBigInteger('gl_id');
            $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->decimal('due_amount', 15, 2)->nullable();
            $table->decimal('paid_amount', 15, 2);
            $table->decimal('balance_amount', 15, 2)->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_other_receipt_details');
    }
};
