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
        Schema::table('products', function (Blueprint $table) {
            $table->double('rate')->after('name')->default(0)->comment('calaculate loan amount');
            $table->integer('charge_status')->after('rate')->default(0)->comment('0-charges, 1-percentage');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('rate');
            $table->dropColumn('charge_status');
        });
    }
};
