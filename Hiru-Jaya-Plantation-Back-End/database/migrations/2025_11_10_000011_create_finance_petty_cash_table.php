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
        Schema::create('finance_petty_cash', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id');
            $table->unsignedBigInteger('bank_id');
            $table->unsignedBigInteger('gl_id');
            $table->string('reference',50)->nullable(true);
            $table->string('description',100);
            $table->decimal('amount',15,2);
            $table->decimal('balance',15,2)->nullable();
            $table->integer('is_remberse')->default(0);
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
            $table->integer('remberse_by')->nullable(true);
            $table->dateTime('remberse_date')->nullable(true);
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('branch_id')->references('id')->on('branches');
            $table->foreign('bank_id')->references('id')->on('banks');
            $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_petty_cash');
    }
};
