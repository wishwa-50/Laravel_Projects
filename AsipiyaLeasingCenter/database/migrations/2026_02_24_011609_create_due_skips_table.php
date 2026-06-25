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
        Schema::create('due_skips', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date_time')->nullable();
            $table->string('skip_type', 100)->nullable();
            $table->string('skip_type_value', 100)->nullable();
            $table->longText('reason')->nullable();
            $table->string('skip_method', 50)->nullable();
            $table->string('status', 20)->nullable();
            $table->unsignedBigInteger('requested_by')->nullable();
            $table->dateTime('requested_at')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->dateTime('approved_at')->nullable();    
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->dateTime('rejected_at')->nullable();    
            $table->string('rejected_note', 255)->nullable();
            $table->integer('affected_loan_count')->default(0); 
            $table->string('apply_token', 100)->nullable();
            $table->dateTime('applied_at')->nullable();
            $table->integer('loan_count')->default(0);
            $table->integer('installment_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('due_skips');
    }
};
