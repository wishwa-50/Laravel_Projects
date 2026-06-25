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
        Schema::create('finance_petty_cash_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('petty_cash_header_id');
            $table->unsignedBigInteger('to_branch_id')->nullable();
            $table->unsignedBigInteger('gl_id');
            $table->string('reference')->nullable();
            $table->decimal('amount', 15, 2);
            $table->foreign('petty_cash_header_id')->references('id')->on('finance_petty_cash_headers');
            $table->foreign('to_branch_id')->references('id')->on('branches');
            $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_petty_cash_details');
    }
};
