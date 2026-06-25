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
        Schema::table('leasing_vehicle_details', function (Blueprint $table) {
            $table->string('photo9')->nullable()->change();
            $table->string('photo10')->nullable()->change();
            $table->string('cr_copy')->nullable()->change();
            $table->string('deletion_copy')->nullable()->change();
            $table->string('revenue_license')->nullable()->change();
            $table->string('supp_inv')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leasing_vehicle_details', function (Blueprint $table) {
            $table->string('photo9')->nullable()->change();
            $table->string('photo10')->nullable()->change();
            $table->string('cr_copy')->nullable()->change();
            $table->string('deletion_copy')->nullable()->change();
            $table->string('revenue_license')->nullable()->change();
            $table->string('supp_inv')->nullable()->change();
        });
    }
};
