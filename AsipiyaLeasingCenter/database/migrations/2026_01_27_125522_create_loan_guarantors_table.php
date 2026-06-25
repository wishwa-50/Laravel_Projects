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
        Schema::create('loan_guarantors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_loan_id');
            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('routs_id')->nullable();
            $table->unsignedBigInteger('center_id')->nullable();
            $table->unsignedBigInteger('groups_id')->nullable();
            $table->string('type', 45)->nullable()->comment("cross customer\nguaranter\nfamily_member\n");
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('customer_loan_id')->references('id')->on('customer_loans');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->foreign('routs_id')->references('id')->on('routes');
            $table->foreign('center_id')->references('id')->on('centers');
            $table->foreign('groups_id')->references('id')->on('groups');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_guarantors');
    }
};
