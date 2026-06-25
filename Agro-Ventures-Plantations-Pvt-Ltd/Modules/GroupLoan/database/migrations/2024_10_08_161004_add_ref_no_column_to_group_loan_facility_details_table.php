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
        Schema::table('group_loan_facility_details', function (Blueprint $table) {
            $table->integer('ref_no')->nullable()->after('approved_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_loan_facility_details', function (Blueprint $table) {
            $table->dropColumn('ref_no');
        });
    }
};
