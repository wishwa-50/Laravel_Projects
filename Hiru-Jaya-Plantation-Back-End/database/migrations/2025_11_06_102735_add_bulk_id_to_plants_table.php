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
        Schema::table('plants', function (Blueprint $table) {
             $table->unsignedBigInteger('bulk_id')->nullable()->after('plant_state_id');
                $table->foreign('bulk_id')->references('id')->on('plant_bulks')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plants', function (Blueprint $table) {
            $table->dropForeign(['bulk_id']);
            $table->dropColumn('bulk_id');
        });
    }
};
