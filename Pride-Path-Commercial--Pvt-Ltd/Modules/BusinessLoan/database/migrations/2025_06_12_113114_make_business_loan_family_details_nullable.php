<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('business_loan_family_details', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable()->change();
            $table->string('spouse_nic')->nullable()->change();
            $table->string('spouse_name')->nullable()->change();
            $table->unsignedBigInteger('relationship_id')->nullable()->change();
            $table->date('dob')->nullable()->change();
            $table->integer('no_of_family_members')->nullable()->change();
            $table->integer('no_of_dependents')->nullable()->change();
            $table->string('mobile_no')->nullable()->change();
            $table->unsignedBigInteger('education_id')->nullable()->change();
            $table->string('occupation')->nullable()->change();
            $table->enum('status', ['active', 'inactive'])->nullable()->default('active')->change();
        });
    }

    public function down(): void
    {
        Schema::table('business_loan_family_details', function (Blueprint $table) {
            $table->unsignedBigInteger('customer_id')->nullable(false)->change();
            $table->string('spouse_nic')->nullable(false)->change();
            $table->string('spouse_name')->nullable(false)->change();
            $table->unsignedBigInteger('relationship_id')->nullable(false)->change();
            $table->date('dob')->nullable(false)->change();
            $table->integer('no_of_family_members')->nullable(false)->change();
            $table->integer('no_of_dependents')->nullable(false)->change();
            $table->string('mobile_no')->nullable(false)->change();
            $table->unsignedBigInteger('education_id')->nullable(false)->change();
            $table->string('occupation')->nullable(false)->change();
            $table->enum('status', ['active', 'inactive'])->nullable(false)->default('active')->change();
        });
    }
};

