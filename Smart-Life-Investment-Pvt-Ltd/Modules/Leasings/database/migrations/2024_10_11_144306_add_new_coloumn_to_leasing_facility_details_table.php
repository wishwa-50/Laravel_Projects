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
            $table->dropColumn('reminder_type');
        });
        Schema::table('leasing_facility_details', function (Blueprint $table) {
            $table->enum('reminder_type', ['pending', 'reminder_1', 'reminder_2', 'reminder_3', 'termination'])->default('pending');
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
