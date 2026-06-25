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
        Schema::table('group_loan_credit_evaluations', function (Blueprint $table) {
            $table->dropForeign(['business_category_id']);
            $table->foreign('business_category_id')
                ->references('id')
                ->on('sectors');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('group_loan_credit_evaluations', function (Blueprint $table) {});
    }
};
