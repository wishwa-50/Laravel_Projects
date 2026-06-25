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
        Schema::table('payment_discounts', function (Blueprint $table) {
            $table->double('interest_discount_amount')->default(0)->after('discount_amount')->nullable();
            $table->double('od_discount_amount')->default(0)->after('interest_discount_amount')->nullable();
            $table->longText('approved_remark')->after('remark')->nullable();
            $table->integer('approved_user')->after('approved_remark')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_discounts', function (Blueprint $table) {
            $table->dropColumn('interest_discount_amount');
            $table->dropColumn('od_discount_amount');
            $table->dropColumn('approved_remark');
            $table->dropColumn('approved_user');
        });
    }
};
