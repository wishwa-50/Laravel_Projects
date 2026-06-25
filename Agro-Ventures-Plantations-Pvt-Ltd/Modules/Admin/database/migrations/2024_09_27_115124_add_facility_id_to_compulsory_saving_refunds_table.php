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
        Schema::table('compulsory_saving_refunds', function (Blueprint $table) {
            $table->enum('status', ['pending', 'confirmed', 'rejected'])->default('pending')->after('refund_date');
            $table->unsignedBigInteger('approved_user')->nullable()->after('status');
            $table->foreign('approved_user')->references('id')->on('users');
            $table->string('approved_comment')->nullable()->after('approved_user');
            $table->unsignedBigInteger('reject_user')->nullable()->after('approved_comment');
            $table->foreign('reject_user')->references('id')->on('users');
            $table->string('reject_comment')->nullable()->after('reject_user');
            $table->string('payment_type')->nullable()->after('reject_comment');
            $table->string('request_comment')->nullable()->after('payment_type');
            $table->date('request_date')->nullable()->after('request_comment');
            $table->date('approved_date')->nullable()->after('request_date');
            $table->date('reject_date')->nullable()->after('approved_date');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('compulsory_saving_refunds', function (Blueprint $table) {

        });
    }
};
