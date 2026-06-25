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
        Schema::table('finance_fixed_asset', function (Blueprint $table) {
            $table->integer('ref_no')->nullable()->after('accumilated_depreciation_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_fixed_asset', function (Blueprint $table) {
            
        });
    }
};
