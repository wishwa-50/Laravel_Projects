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
        Schema::table('pawning_loans', function (Blueprint $table) {
            $table->enum('auction_status', ['pending', 'processing', 'completed', 'cancelled'])
                  ->default('pending')
                  ->after('loan_status')
                  ->comment('Status of the auction for the loan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pawning_loans', function (Blueprint $table) {
            $table->dropColumn('auction_status');
        });
    }
};
