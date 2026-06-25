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
        Schema::create('leasing_facility_has_activations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('leasing_facility_details');
            $table->unsignedBigInteger('approved_user_id');
            $table->foreign('approved_user_id')->references('id')->on('users');
            $table->string('ip');
            $table->dateTime('date_time');
            $table->enum('status', ['activated'])->nullable();
            $table->enum('payment_type', ['online_payment','banked'])->nullable();
            $table->unsignedBigInteger('bank_id')->nullable();
            $table->foreign('bank_id')->references('id')->on('banks');
            $table->unsignedBigInteger('detail_id')->nullable();
            $table->foreign('detail_id')->references('id')->on('bank_accounts');
            $table->text('reference')->nullable();
            $table->text('remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leasing_facility_has_activations');
    }
};
