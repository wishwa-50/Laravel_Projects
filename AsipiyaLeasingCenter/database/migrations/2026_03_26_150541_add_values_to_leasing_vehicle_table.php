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
        Schema::table('leasing_vehicle', function (Blueprint $table) {
            $table->decimal('market_value', 15, 2)->nullable();
            $table->decimal('forced_sale_value', 15, 2)->nullable();
            $table->decimal('invoice_value', 15, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leasing_vehicle', function (Blueprint $table) {
            $table->dropColumn(['market_value', 'forced_sale_value', 'invoice_value']);
        });
    }
};
