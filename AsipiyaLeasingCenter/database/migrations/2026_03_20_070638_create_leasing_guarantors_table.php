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
        Schema::create('leasing_guarantor', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_leasing_loan_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->integer('guarantor_index')->nullable();
            $table->string('type')->nullable();
            
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('customer_leasing_loan_id')
                  ->references('id')
                  ->on('customer_leasing_loan')
                  ->onDelete('cascade');
                  
            $table->foreign('customer_id')
                  ->references('id')
                  ->on('customers')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_guarantor');
    }
};
