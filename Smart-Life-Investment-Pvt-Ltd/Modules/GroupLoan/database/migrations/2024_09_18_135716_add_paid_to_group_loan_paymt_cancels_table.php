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
        Schema::table('group_loan_paymt_cancels', function (Blueprint $table) {
            $table->unsignedBigInteger('reject_user_id')->nullable();
            $table->string('reject_ip')->nullable();
            $table->string('reject_user_remark')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_loan_paymt_cancels', function (Blueprint $table) {
            $table->dropColumn('reject_user_id');
            $table->dropColumn('reject_ip');
            $table->dropColumn('reject_user_remark');
        });
    }
};
