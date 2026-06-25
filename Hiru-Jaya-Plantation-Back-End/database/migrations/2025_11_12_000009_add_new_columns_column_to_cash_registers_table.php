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
        Schema::table('cash_registers', function (Blueprint $table) {
            $table->decimal('cheque_in_hand',15,2)->default(0)->after('cash_in_hand');
            $table->decimal('cheque_closing_balance',15,2)->default(0)->after('closing_blance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cash_registers', function (Blueprint $table) {
            $table->dropColumn('cheque_in_hand');
            $table->dropColumn('cheque_closing_balance');
        });
    }
};
