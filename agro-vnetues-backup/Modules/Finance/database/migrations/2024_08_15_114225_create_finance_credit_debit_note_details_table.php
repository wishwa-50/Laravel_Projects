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
        Schema::create('finance_credit_debit_note_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('credit_debit_note_id');
            $table->enum('type', ['CR', 'DR']);
            $table->unsignedBigInteger('gl_id');
            $table->decimal('amount',15,2);
            $table->string('remarks',100)->nullable(true);
            $table->foreign('credit_debit_note_id')->references('id')->on('finance_credit_debit_note_header');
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
        Schema::dropIfExists('finance_credit_debit_note_details');
    }
};
