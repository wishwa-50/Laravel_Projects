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
        Schema::table('business_loan_facility_charges', function (Blueprint $table) {
            $table->enum('status', ['pending', 'paid' ,'pending-cancel','cancled'])->change();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_loan_facility_charges', function (Blueprint $table) {});
    }
};
