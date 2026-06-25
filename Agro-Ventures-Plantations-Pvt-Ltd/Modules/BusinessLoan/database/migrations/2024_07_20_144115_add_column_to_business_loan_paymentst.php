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
        Schema::table('business_loan_payments', function (Blueprint $table) {
            $table->enum('data_source', ['web','app'])->default('web')->after('payment_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_loan_payments', function (Blueprint $table) {
            $table->dropColumn('data_source');
        });
    }
};
