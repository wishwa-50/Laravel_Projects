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
        Schema::table('finance_goods_return_note_header', function (Blueprint $table) {
            $table->decimal('tax_rate', 15, 2)->nullable(true)->after('reason');
            $table->decimal('tax', 15, 2)->nullable(true)->after('tax_rate');
            $table->decimal('total_cost', 15, 2)->nullable(true)->after('tax');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_goods_return_note_header', function (Blueprint $table) {
            $table->dropColumn('tax_rate');
            $table->dropColumn('tax');
            $table->dropColumn('total_cost');
        });
    }
};
