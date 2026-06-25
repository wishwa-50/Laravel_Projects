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
        Schema::table('leasing_payment_cancels', function (Blueprint $table) {
            $table->unsignedBigInteger('reject_user_id')->nullable();
            $table->foreign('reject_user_id')->references('id')->on('users');
            $table->string('reject_user_remark')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leasing_payment_cancels', function (Blueprint $table) {
            $table->dropColumn('reject_user_id');
            $table->dropColumn('reject_user_remark');
        });
    }
};
