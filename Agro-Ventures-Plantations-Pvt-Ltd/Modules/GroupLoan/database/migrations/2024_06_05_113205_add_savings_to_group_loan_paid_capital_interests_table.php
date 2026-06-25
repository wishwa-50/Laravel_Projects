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
        Schema::table('group_loan_paid_capital_interests', function (Blueprint $table) {
             $table->float('savings', 11, 2)->default(0)->after('facility_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_loan_paid_capital_interests', function (Blueprint $table) {
           $table->dropColumn('savings');
        });
    }
};
