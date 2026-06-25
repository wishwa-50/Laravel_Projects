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
        Schema::create('finance_bank_transfers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id')->nullable(true);
            $table->unsignedBigInteger('from_bank_id');
            $table->unsignedBigInteger('to_bank_id');
            $table->unsignedBigInteger('bank_branch_id');
            $table->decimal('amount', 15, 2);
            $table->string('description', 200)->nullable(true);
            $table->string('reference', 200)->nullable(true);
            $table->integer('ref_no')->nullable(true);
            $table->integer('created_by')->unsigned();
            $table->dateTime('created_date');
            $table->integer('updated_by')->nullable(true);
            $table->dateTime('updated_date')->nullable(true);
            $table->integer('approved_by')->nullable(true);
            $table->dateTime('approved_date')->nullable(true);
            $table->integer('rejected_by')->nullable(true);
            $table->dateTime('rejected_date')->nullable(true);
            $table->integer('deleted_by')->nullable(true);
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->foreign('from_bank_id')->references('id')->on('banks');
            $table->foreign('to_bank_id')->references('id')->on('banks');
            $table->foreign('bank_branch_id')->references('id')->on('bank_branches');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_bank_transfers');
    }
};
