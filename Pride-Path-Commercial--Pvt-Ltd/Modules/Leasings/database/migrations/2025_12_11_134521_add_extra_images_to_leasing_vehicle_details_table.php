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
            $table->text('photo9')->after('photo4');
            $table->text('photo10')->after('photo9');
            $table->text('deletion_copy')->after('cr_copy');
            $table->text('revenue_license')->after('deletion_copy');
            $table->text('supp_inv')->after('revenue_license');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leasing_vehicle_details', function (Blueprint $table) {
            $table->dropColumn('photo9');
            $table->dropColumn('photo10');
            $table->dropColumn('deletion_copy');
            $table->dropColumn('revenue_license');
            $table->dropColumn('supp_inv');
        });
    }
};
