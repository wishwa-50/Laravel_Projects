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
        Schema::create('finance_journal_entries_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('journal_entry_id');
            $table->unsignedBigInteger('gl_id');
            $table->decimal('credit_amount',15,2)->nullable(true);
            $table->decimal('debit_amount',15,2)->nullable(true);
            $table->string('remarks',100)->nullable(true);
            $table->foreign('journal_entry_id')->references('id')->on('finance_journal_entries_header');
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
        Schema::dropIfExists('finance_journal_entries_details');
    }
};
