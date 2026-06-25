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
        Schema::create('leasing_reminder_letters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('leasing_facility_details');
            $table->string('letter_type');
            $table->unsignedBigInteger('issued_by');
            $table->foreign('issued_by')->references('id')->on('users');
            $table->unsignedBigInteger('inactive_user')->nullable();
            $table->foreign('inactive_user')->references('id')->on('users');
            $table->date('issue_date');
            $table->date('inactive_date')->nullable();
            $table->string('ip', 45);
            $table->string('inactive_ip', 45)->nullable();
            $table->string('comment')->nullable();
            $table->date('last_pay_date')->nullable();
            $table->enum('status', [ 'active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_reminder_letters');
    }
};
