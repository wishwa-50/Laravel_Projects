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
        Schema::table('cash_in_banks', function (Blueprint $table) {
            $table->string('ref_no')->nullable()->after('banked_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cash_in_banks', function (Blueprint $table) {
            $table->dropColumn('ref_no');
        });
    }
};
