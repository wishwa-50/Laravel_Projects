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
        Schema::table('leasing_facility_details', function (Blueprint $table) {
            $table->float('cash_in_hand_insurance_premium',11,2)->nullable()->after('insurance_premium');
            $table->float('capitalized_insurance_premium',11,2)->nullable()->after('insurance_premium');
            $table->float('cash_in_hand_rmv_charges',11,2)->nullable()->after('rmv_charges');
            $table->float('capitalized_rmv_charge',11,2)->nullable()->after('rmv_charges');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leasing_facility_details', function (Blueprint $table) {

        });
    }
};
