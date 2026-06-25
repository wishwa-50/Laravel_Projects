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
            $table->tinyInteger('inter_branch')->nullable()->after('show_to_branch');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_charts_of_accounts', function (Blueprint $table) {
            //
        });
    }
};
