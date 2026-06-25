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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id')->nullable()->after('password');
            $table->unsignedBigInteger('module_id')->nullable()->after('company_id');
            $table->unsignedBigInteger('employee_id')->nullable()->after('module_id');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropColumn('company_id');
            $table->dropForeign(['module_id']);
            $table->dropColumn('module_id');
            $table->dropForeign(['employee_id']);
            $table->dropColumn('employee_id');
        });
    }
};
