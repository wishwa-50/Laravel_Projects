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
        Schema::table('finance_charts_of_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('category_id')->nullable()->after('sub_category_id');
            $table->foreign('category_id')->references('id')->on('finance_categories');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_charts_of_accounts', function (Blueprint $table) {
            $table->dropColumn('category_id');
        });
    }
};
