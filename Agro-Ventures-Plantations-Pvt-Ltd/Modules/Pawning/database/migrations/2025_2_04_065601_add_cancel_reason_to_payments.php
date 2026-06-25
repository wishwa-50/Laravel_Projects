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
        Schema::table('pawning_payments', function (Blueprint $table) {
            $table->string('cancel_reason')->nullable()->after('remark');
            $table->integer('cancel_approved_user')->nullable()->after('cancel_reason');
            $table->integer('cancel_user')->nullable()->after('cancel_approved_user');
            $table->string('cancel_approved_user_comment')->nullable()->after('cancel_user');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pawning_payments', function (Blueprint $table) {
            $table->dropColumn('cancel_reason');
            $table->dropColumn('cancel_approved_user');
            $table->dropColumn('cancel_approved_user_comment');
        });
    }
};
