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
        Schema::table('leasing_yard_check_lists', function (Blueprint $table) {
            $table->boolean('key')->default(0);
            $table->string('key_remark')->nullable();
            $table->boolean('insurance')->default(0);
            $table->string('insurance_remark')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leasing_yard_check_lists', function (Blueprint $table) {
            $table->dropColumn('key');
            $table->dropColumn('key_remark');
            $table->dropColumn('insurance');
            $table->dropColumn('insurance_remark');
        });
    }
};
