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
        Schema::table('finance_goods_return_note_details', function (Blueprint $table) {
            $table->integer('received_qty')->nullable(true)->after('qty');
            $table->decimal('tax_amount', 15, 2)->nullable(true)->after('amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_goods_return_note_details', function (Blueprint $table) {
            $table->dropColumn('received_qty');
            $table->dropColumn('tax_amount');
        });
    }
};
