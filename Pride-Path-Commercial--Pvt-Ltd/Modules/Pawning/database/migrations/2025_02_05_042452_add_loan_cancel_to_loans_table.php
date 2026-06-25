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
        Schema::table('pawning_loans', function (Blueprint $table) {
            $table->string('cancel_request_reason')->nullable()->after('loan_renewal_date');
            $table->integer('cancel_request_user')->nullable()->after('cancel_request_reason');
            $table->string('cancel_reason')->nullable()->after('cancel_request_user');
            $table->integer('canceled_user')->nullable()->after('cancel_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pawning_loans', function (Blueprint $table) {
            $table->dropColumn('cancel_request_reason');
            $table->dropColumn('cancel_request_user');
            $table->dropColumn('cancel_reason');
            $table->dropColumn('canceled_user');
        });
    }
};
