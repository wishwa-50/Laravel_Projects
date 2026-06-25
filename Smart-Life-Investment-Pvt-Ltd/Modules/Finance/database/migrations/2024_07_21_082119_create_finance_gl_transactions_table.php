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
        Schema::create('finance_gl_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gl_id');
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->integer('reference_no');
            $table->enum('transaction_type', ['CR', 'DR']);
            $table->string('transaction_category', 5);
            $table->decimal('transaction_amount', 15, 2);
            $table->date('transaction_date');
            $table->integer('created_by')->unsigned()->nullable(true);
            $table->integer('updated_by')->nullable(true);
            $table->integer('deleted_by')->nullable(true);
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');
            $table->foreign('branch_id')->references('id')->on('branches');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_gl_transactions');
    }
};
