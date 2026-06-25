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
        Schema::table('holiday_calenders', function (Blueprint $table) {
            $table->string('holiday_name')->nullable()->after('branch_id');
            $table->unsignedBigInteger('holiday_type_id')->nullable()->after('holiday_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('holiday_calenders', function (Blueprint $table) {
            $table->dropColumn('holiday_name');
            $table->dropColumn('holiday_type_id');
        });
    }
};
