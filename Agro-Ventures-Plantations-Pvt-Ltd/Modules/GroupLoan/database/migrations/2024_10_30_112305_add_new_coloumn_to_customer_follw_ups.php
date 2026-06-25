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
        Schema::table('customer_follw_ups', function (Blueprint $table) {
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('group_loan_facility_details');
            $table->date('next_follw_date');
            $table->longText('comment')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_follw_ups', function (Blueprint $table) {
            $table->dropColumn('facility_id');
            $table->dropColumn('next_follw_date');
            $table->dropColumn('comment');
        });
    }
};
