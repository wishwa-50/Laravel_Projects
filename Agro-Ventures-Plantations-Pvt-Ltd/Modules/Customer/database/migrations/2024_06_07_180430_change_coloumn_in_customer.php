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
        Schema::table('customers', function (Blueprint $table) {
            // Drop existing columns
            $table->dropColumn('g_s_division_name');
            $table->dropColumn('title');

            // Add new columns as unsigned big integer
            $table->unsignedBigInteger('g_s_division_name_id')->nullable();
            $table->unsignedBigInteger('title_id')->nullable();

            // Add foreign key constraints if necessary
             $table->foreign('g_s_division_name_id')->references('id')->on('admin_g_s')->onDelete('set null');
             $table->foreign('title_id')->references('id')->on('titles')->onDelete('cascade');



        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            // Drop the newly added columns
        });
    }
};
