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
        Schema::create('customer_leasing', function (Blueprint $table) {
            $table->id();
            $table->string('customer_leasing_loan_no')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('introducer_id')->nullable();
            $table->string('leasing_loan_code')->nullable();
            $table->enum('status', ['Draft', 'Pending', 'Approved', 'Rejected', 'Closed'])->default('Draft');
            $table->json('current_progress_data')->nullable();
            
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
            $table->foreign('introducer_id')->references('id')->on('introducers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_leasing');
    }
};
