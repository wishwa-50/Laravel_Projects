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
        Schema::table('group_loan_charges_cancels', function (Blueprint $table) {
             $table->foreignId('cash_register_id')->nullable()->constrained('cash_registers')->after('id');
        });
         Schema::table('business_loan_charges_cancels', function (Blueprint $table) {
             $table->foreignId('cash_register_id')->nullable()->constrained('cash_registers')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_loan_charges_cancels', function (Blueprint $table) {
              $table->dropColumn('cash_register_id');
        });

         Schema::table('business_loan_charges_cancels', function (Blueprint $table) {
              $table->dropColumn('cash_register_id');
        });
    }
};
