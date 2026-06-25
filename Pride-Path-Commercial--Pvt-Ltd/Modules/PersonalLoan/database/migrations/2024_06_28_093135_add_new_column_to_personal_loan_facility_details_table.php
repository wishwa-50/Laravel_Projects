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
            $table->enum('data_sheet_status', ['pending', 'issued'])->default('pending')->after('facility_charges_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('personal_loan_facility_details', function (Blueprint $table) {
            $table->dropColumn('data_sheet_status');
        });
    }
};
