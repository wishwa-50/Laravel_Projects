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
        Schema::table('finance_gl_transactions', function (Blueprint $table) {
            $table->tinyInteger('status')->nullable()->comment('0-Rejected, 1-Approved')->after('transaction_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_gl_transactions', function (Blueprint $table) {
            
        });
    }
};
