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
        Schema::create('business_loan_default_write_offs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facility_id');
            $table->foreign('facility_id')->references('id')->on('business_loan_facility_details');
            $table->float('total_default', 11, 2);
            $table->float('total_areas_amount', 11, 2);
            $table->float('write_off_amount', 11, 2);
            $table->enum('status', ['pending', 'approved'])->default('pending');
            $table->date('date');
            $table->unsignedBigInteger('summery_id')->nullable();
            $table->unsignedBigInteger('request_user')->nullable();
            $table->unsignedBigInteger('approved_user')->nullable();
            $table->string('request_remark')->nullable();
            $table->string('approved_remark')->nullable();
            $table->string('request_ip')->nullable();
            $table->string('approved_ip')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_loan_default_write_offs');
    }
};
