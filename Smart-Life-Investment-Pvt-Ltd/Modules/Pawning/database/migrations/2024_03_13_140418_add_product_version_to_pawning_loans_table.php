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
        Schema::table('pawning_loans', function (Blueprint $table) {
            $table->integer('main_product_id')->nullable()->after('canceled_user');
            $table->integer('product_version')->default(0)->after('main_product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pawning_loans', function (Blueprint $table) {
            $table->dropColumn('main_product_id');
            $table->dropColumn('product_version');
        });
    }
};
