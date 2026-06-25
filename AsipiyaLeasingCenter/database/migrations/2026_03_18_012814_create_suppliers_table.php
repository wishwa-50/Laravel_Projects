<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    /**
     * Run the migrations.
     */public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('nic')->unique()->nullable(); // Unique identifier
            $table->string('name');
            $table->string('name_in_cheque')->nullable();
            $table->string('occupation')->nullable();
            $table->decimal('income', 15, 2)->default(0.00); // Memory safe decimal for currency 💰
            $table->text('address')->nullable();
            $table->string('contact_no')->nullable();

            // Location Data
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            // Tracking & Meta
            // $table->foreignId('created_by')->nullable()->constrained('users'); // Reference to user table
            $table->softDeletes(); // Required for your SoftDeletes trait 🗑️
            $table->timestamps(); // Handles created_at and updated_at automatically
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
