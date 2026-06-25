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
        Schema::create('facility_cash_outs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cash_register_id');
            $table->unsignedBigInteger('cashier_id');
            $table->string('module');
            $table->integer('facility_id');
            $table->decimal('amount', 15, 2);
            $table->date('date');
            $table->enum('status',['approved', 'pending', 'rejected'])->default('approved');
            $table->text('description')->nullable();
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
            $table->foreign('cashier_id')->references('id')->on('cashiers');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('approved_by')->references('id')->on('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facility_cash_outs');
    }
};

