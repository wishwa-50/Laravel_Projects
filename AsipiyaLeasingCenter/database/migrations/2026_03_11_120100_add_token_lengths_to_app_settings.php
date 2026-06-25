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
        Schema::table('app_settings', function (Blueprint $table) {
            $table->json('customer_token_lengths')->nullable()->after('customer_no_format_auto_no');
            $table->json('loan_token_lengths')->nullable()->after('loan_no_format');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            $table->dropColumn('customer_token_lengths');
            $table->dropColumn('loan_token_lengths');
        });
    }
};
