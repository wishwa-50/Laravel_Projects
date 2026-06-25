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
        Schema::table('facility_recovery_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('facility_id')->after('customer_id');
            $table->foreign('facility_id')->references('id')->on('group_loan_facility_details');
            $table->enum('status', ['pending', 'confirmed', 'rejected'])->default('pending')->after('recovery_date');
            $table->unsignedBigInteger('approved_user')->nullable()->after('status');
            $table->foreign('approved_user')->references('id')->on('users');
            $table->string('approved_comment')->nullable()->after('approved_user');
            $table->unsignedBigInteger('reject_user')->nullable()->after('approved_comment');
            $table->foreign('reject_user')->references('id')->on('users');
            $table->string('reject_comment')->nullable()->after('reject_user');
            $table->date('request_date')->nullable()->after('reject_comment');
            $table->date('approved_date')->nullable()->after('request_date');
            $table->date('reject_date')->nullable()->after('approved_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('facility_recovery_transactions', function (Blueprint $table) {

        });
    }
};
