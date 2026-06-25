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
        Schema::create('group_mappings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('group_id');
            $table->foreign('group_id')->references('id')->on('group_mapping_groups');
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->unsignedBigInteger('guarantor_1_id');
            $table->foreign('guarantor_1_id')->references('id')->on('customers');
            $table->unsignedBigInteger('guarantor_2_id');
            $table->foreign('guarantor_2_id')->references('id')->on('customers');
            $table->unsignedBigInteger('guarantor_3_id');
            $table->foreign('guarantor_3_id')->references('id')->on('customers');
            $table->unsignedBigInteger('guarantor_4_id')->nullable();
            $table->foreign('guarantor_4_id')->references('id')->on('customers');
            $table->string('facility_code');
            $table->date('joining_date');
            $table->unsignedBigInteger('created_by')->nullable();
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
        Schema::dropIfExists('group_mappings');
    }
};
