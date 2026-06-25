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
        Schema::table('sales_person_has_hierarchy', function (Blueprint $table) {
            $table->unsignedBigInteger('reporting_sales_person')->nullable()->after('sales_person_id');
                $table->foreign('reporting_sales_person')
                      ->references('id')
                      ->on('sales_persons')
                      ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales_person_has_hierarchy', function (Blueprint $table) {
            $table->dropForeign(['reporting_sales_person']);
            $table->dropColumn('reporting_sales_person');
        });
    }
};
