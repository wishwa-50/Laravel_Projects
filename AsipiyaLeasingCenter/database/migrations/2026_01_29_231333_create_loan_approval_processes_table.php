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
        Schema::create('loan_approval_processes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 45)->nullable();
            $table->double('minimum_loan_amount', 15, 2)->nullable();
            $table->double('maximum_loan_amount', 15, 2)->nullable();
            $table->string('approval_type', 45)->nullable()->comment('only for order, no order');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_approval_processes');
    }
};
