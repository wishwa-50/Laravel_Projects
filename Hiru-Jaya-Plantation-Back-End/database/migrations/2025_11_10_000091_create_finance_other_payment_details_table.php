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
        Schema::create('finance_other_payment_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('other_payment_header_id');
            $table->unsignedBigInteger('to_branch_id')->nullable(true);
            $table->unsignedBigInteger('gl_id');
            $table->decimal('amount', 15, 2);
            $table->string('reference')->nullable(true);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('other_payment_header_id')->references('id')->on('finance_other_payment_headers');
            $table->foreign('to_branch_id')->references('id')->on('branches');
            $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_other_payment_details');
    }
};
