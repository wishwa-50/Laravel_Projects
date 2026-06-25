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
            $table->integer('main_product_id')->nullable()->after('charge_status');
            $table->integer('version')->default(0)->after('main_product_id');
            $table->integer('is_latest')->default(1)->after('version');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('main_product_id');
            $table->dropColumn('version');
            $table->dropColumn('is_latest');
        });
    }
};
