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
        Schema::table('business_loan_pos_payments', function (Blueprint $table) {
            $table->text('reject_request_reason')->nullable()->after('remarks');

            $table->unsignedBigInteger('reject_request_user')->nullable()->after('reject_request_reason');
            $table->foreign('reject_request_user')->references('id')->on('users');

            $table->unsignedBigInteger('request_approved_user')->nullable()->after('reject_request_user');
            $table->foreign('request_approved_user')->references('id')->on('users');

            $table->text('request_approved_comment')->nullable()->after('reject_request_user');

            $table->unsignedBigInteger('request_reject_user')->nullable()->after('request_approved_user');
            $table->foreign('request_reject_user')->references('id')->on('users');

            $table->text('request_reject_comment')->nullable()->after('request_reject_user');

            $table->dateTime('request_date')->nullable()->after('request_reject_comment');
            $table->dateTime('approved_date')->nullable()->after('request_date');
            $table->dateTime('reject_date')->nullable()->after('request_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('business_loan_pos_payments', function (Blueprint $table) {
            $table->dropColumn('reject_request_reason');
            $table->dropColumn('request_date');
            $table->dropColumn('approved_date');

            $table->dropForeign(['reject_request_user']);
            $table->dropColumn('reject_request_user');

            $table->dropForeign(['request_approved_user']);
            $table->dropColumn('request_approved_user');

            $table->dropForeign(['request_reject_user']);
            $table->dropColumn('request_reject_user');

        });
    }
};
