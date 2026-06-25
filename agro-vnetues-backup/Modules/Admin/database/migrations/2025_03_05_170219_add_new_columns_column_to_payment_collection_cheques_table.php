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
        Schema::table('payment_collection_cheques', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_register_id')->nullable()->after('branch_id');
            $table->foreign('cash_register_id')->references('id')->on('cash_registers');
            $table->unsignedBigInteger('cashier_id')->nullable()->after('cash_register_id');
            $table->foreign('cashier_id')->references('id')->on('cashiers');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_collection_cheques', function (Blueprint $table) {
            $table->dropForeign(['cash_register_id']);
            $table->dropColumn('cash_register_id');
            $table->dropForeign(['cashier_id']);
            $table->dropColumn('cashier_id');
        });
    }
};

