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
        Schema::create('group_loan_customer_family_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->string('spouce_nic');
            $table->string('spouce_name');
            $table->unsignedBigInteger('relationship_id');
            $table->foreign('relationship_id')->references('id')->on('relationships');
            $table->unsignedBigInteger('center_id');
            $table->foreign('center_id')->references('id')->on('group_loan_centers');
            $table->date('dob');
            $table->integer('no_of_family_members');
            $table->integer('no_of_dependents');
            $table->string('mobile_no');
            $table->string('education');
            $table->unsignedBigInteger('occupation');
            $table->foreign('occupation')->references('id')->on('occupations');
            $table->float('other_income', 11, 2)->nullable();
            $table->string('moveable_property')->nullable();
            $table->string('immovable_property')->nullable();
            $table->float('saving', 11, 2)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('users');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('users');
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->foreign('deleted_by')->references('id')->on('users');
            $table->unsignedBigInteger('facility_code_id')->nullable();
            $table->foreign('facility_code_id')->references('id')->on('group_loan_loan_codes');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_loan_customer_family_details');
    }
};
