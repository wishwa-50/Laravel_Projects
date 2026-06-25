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
        Schema::create('loan_comments', function (Blueprint $table) {
            $table->id();
            $table->string('description', 255);
            $table->foreignId('loan_id')->constrained('customer_loans', 'id');
            $table->unsignedBigInteger('user_id'); // Not a foreign key as requested
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_comments');
    }
};
