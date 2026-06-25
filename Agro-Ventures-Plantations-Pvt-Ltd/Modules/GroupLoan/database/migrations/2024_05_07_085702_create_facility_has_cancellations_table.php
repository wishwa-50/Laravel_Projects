<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('facility_has_cancellations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('group_loan_facility_details');
            $table->longText('request_remark');
            $table->unsignedBigInteger('request_user_id');
            $table->foreign('request_user_id')->references('id')->on('users');
            $table->unsignedBigInteger('approved_user_id')->nullable();
            $table->foreign('approved_user_id')->references('id')->on('users');
            $table->longText('approved_remark')->nullable();
            $table->enum('status', ['pending', 'rejected', 'approved'])->default('pending');
            $table->unsignedBigInteger('created_by');
            $table->foreign('created_by')->references('id')->on('users');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users');
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->foreign('deleted_by')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facility_has_cancellations');
    }
};
