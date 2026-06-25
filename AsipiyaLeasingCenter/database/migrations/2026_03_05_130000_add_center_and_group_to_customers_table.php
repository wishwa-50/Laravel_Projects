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
            $table->unsignedBigInteger('center_id')->nullable()->after('route_id');
            $table->unsignedBigInteger('group_id')->nullable()->after('center_id');

            // Optional: Add foreign keys if they exist in the system
            // $table->foreign('center_id')->references('id')->on('centers')->onDelete('set null');
            // $table->foreign('group_id')->references('id')->on('groups')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['center_id', 'group_id']);
        });
    }
};
