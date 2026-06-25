<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('personal_loan_facility_details', function (Blueprint $table) {
            $table->unsignedBigInteger('route_id')->nullable()->after('facility_code');
            $table->foreign('route_id')->references('id')->on('personal_loan_routes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personal_loan_facility_details', function (Blueprint $table) {
            $table->dropColumn('route_id');
        });
    }
};
