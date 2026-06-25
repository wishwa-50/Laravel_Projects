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
        Schema::table('business_loan_single_facility_actives', function (Blueprint $table) {
            $table->integer('ref_no')->nullable()->after('active_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_loan_single_facility_actives', function (Blueprint $table) {
            $table->dropColumn('ref_no');
        });
    }
};
