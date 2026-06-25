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
        Schema::table('finance_goods_received_note_details', function (Blueprint $table) {
            $table->integer('request_qty')->nullable()->after('item_id');
            $table->integer('available_qty')->nullable()->after('qty');
            $table->decimal('tax_amount', 15, 2)->nullable()->after('amount');
            $table->boolean('ora')->nullable()->after('tax_amount');
            $table->boolean('ula')->nullable()->after('ora');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('finance_goods_received_note_details', function (Blueprint $table) {
            $table->dropColumn('request_qty');
            $table->dropColumn('tax_amount');
            $table->dropColumn('ora');
            $table->dropColumn('ula');
        });
    }
};
