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
        Schema::table('customer_loans', function (Blueprint $table) {
            $table->unsignedBigInteger('deleted_by')->nullable()->after('updated_by');
            $table->text('deleted_reson')->nullable()->after('deleted_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_loans', function (Blueprint $table) {
            $table->dropColumn(['deleted_by', 'deleted_reson']);
        });
    }
};
