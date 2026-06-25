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
        Schema::table('leasing_facility_has_guarantors', function (Blueprint $table) {
            $table->string('nic_front_side')->nullable()->after('net_income');
            $table->string('nic_back_side')->nullable()->after('nic_front_side');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('', function (Blueprint $table) {
            $table->dropColumn('nic_front_side', 'nic_back_side');
        });
    }
};
