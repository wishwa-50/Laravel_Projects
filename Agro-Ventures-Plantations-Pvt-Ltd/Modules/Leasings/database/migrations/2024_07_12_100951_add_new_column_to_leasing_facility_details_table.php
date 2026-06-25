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
            $table->enum('cheque_define_status',['pending', 'created'])->default('pending')->after('down_payment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leasing_facility_details', function (Blueprint $table) {
            $table->dropColumn('cheque_define_status');
        });
    }
};
