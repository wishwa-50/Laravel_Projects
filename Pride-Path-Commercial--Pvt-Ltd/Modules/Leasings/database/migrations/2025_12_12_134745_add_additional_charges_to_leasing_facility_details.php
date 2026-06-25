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
            $table->float('valuation_charges', 11, 2)->default(0)->after('commission_rate');
            $table->boolean('valuation_charges_capitalize')->default(false)->after('valuation_charges');
            $table->float('doc_charges', 11, 2)->default(0)->after('valuation_charges_capitalize');
            $table->boolean('doc_charges_capitalize')->default(false)->after('doc_charges');
            $table->float('staff_commission', 11, 2)->default(0)->after('doc_charges_capitalize');
            $table->boolean('staff_commission_capitalize')->default(false)->after('staff_commission');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leasing_facility_details', function (Blueprint $table) {
            $table->dropColumn('valuation_charges');
            $table->dropColumn('valuation_charges_capitalize');
            $table->dropColumn('doc_charges');
            $table->dropColumn('doc_charges_capitalize');
            $table->dropColumn('staff_commission');
            $table->dropColumn('staff_commission_capitalize');
        });
    }
};
