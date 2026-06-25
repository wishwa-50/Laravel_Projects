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
        Schema::table('customer_loans', function (Blueprint $table) {
            // $table->string('bank_account_id')->nullable()->after('branch_id')->comment('Stores the external API Bank Account ID or null for Cash');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_loans', function (Blueprint $table) {
            $table->dropColumn('bank_account_id');
        });
    }
};
