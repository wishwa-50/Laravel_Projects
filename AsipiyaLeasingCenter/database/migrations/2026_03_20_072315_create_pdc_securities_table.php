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
        Schema::create('pdc_security', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_leasing_loan_id');
            $table->string('pdc_security_type')->nullable();
            $table->unsignedBigInteger('bank_id')->nullable();
            $table->dateTime('cheque_date')->nullable();
            $table->decimal('cheque_no', 15, 2)->nullable();
            $table->string('ownership')->nullable();
            $table->string('reference_details')->nullable();
            
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('customer_leasing_loan_id')
                  ->references('id')
                  ->on('customer_leasing_loan')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pdc_security');
    }
};
