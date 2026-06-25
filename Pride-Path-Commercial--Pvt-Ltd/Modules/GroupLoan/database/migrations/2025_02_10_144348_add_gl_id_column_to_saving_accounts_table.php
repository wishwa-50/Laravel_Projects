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
        Schema::table('saving_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('gl_id')->nullable()->after('opening_date');
            $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->unsignedBigInteger('interest_gl_id')->nullable()->after('gl_id');
            $table->foreign('interest_gl_id')->references('id')->on('finance_charts_of_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('saving_accounts', function (Blueprint $table) {
            $table->dropForeign(['gl_id']);
            $table->dropColumn('gl_id');
            $table->dropForeign(['interest_gl_id']);
            $table->dropColumn('interest_gl_id');
        });
    }
};
