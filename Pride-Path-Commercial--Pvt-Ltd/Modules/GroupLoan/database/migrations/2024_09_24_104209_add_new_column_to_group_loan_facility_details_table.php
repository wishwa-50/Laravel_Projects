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
            $table->unsignedBigInteger('period_id')->after('product_id')->nullable();
            $table->foreign('period_id')->references('id')->on('group_loan_product_has_periods');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_loan_facility_details', function (Blueprint $table) {
            $table->dropColumn('period_id');
        });
    }
};
