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
        Schema::table('leasing_facility_charges', function (Blueprint $table) {
            $table->enum('status', ['pending', 'pending-cancel', 'cancled', 'paid'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leasing_facility_charges', function (Blueprint $table) {
            $table->enum('status', ['pending', 'pending-cancel', 'cancled', 'paid'])->change();
        });
    }
};
