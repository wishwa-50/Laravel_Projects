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
        Schema::table('product_has_early_settlement_fees', function (Blueprint $table) {
            $table->double('lower_range')->change();
            $table->double('upper_range')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_has_early_settlement_fees', function (Blueprint $table) {
            //
        });
    }
};
