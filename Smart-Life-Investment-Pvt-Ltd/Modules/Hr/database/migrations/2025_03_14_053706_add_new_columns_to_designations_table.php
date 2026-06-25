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
        Schema::table('designations', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id')->nullable()->after('code');
            $table->foreign('company_id')->references('id')->on('companies');
            $table->tinyInteger('has_overtime_pay')->nullable()->after('company_id');
            $table->integer('hierarchy_level')->nullable()->after('has_overtime_pay');
            $table->tinyInteger('status')->default(1)->after('hierarchy_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('designations', function (Blueprint $table) {
            $table->dropColumn('hierarchy_level');
        });
    }
};
