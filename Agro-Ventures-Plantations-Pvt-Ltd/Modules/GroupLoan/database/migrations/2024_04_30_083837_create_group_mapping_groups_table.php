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
        Schema::create('group_mapping_groups', function (Blueprint $table) {
            $table->id();
            $table->string('group_code');
            $table->unsignedBigInteger('center_id');
            $table->foreign('center_id')->references('id')->on('group_loan_centers');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->date('created_date');
            $table->unsignedTinyInteger('member_count')->nullable(false)
                ->default(0)->unsigned()->max(5);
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
        Schema::dropIfExists('group_mapping_groups');
    }
};
