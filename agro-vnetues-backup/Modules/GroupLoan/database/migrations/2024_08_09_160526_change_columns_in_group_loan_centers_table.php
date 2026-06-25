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
        Schema::table('group_loan_centers', function (Blueprint $table) {
            $table->float('lan')->nullable()->change();
            $table->float('long')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('group_loan_centers', function (Blueprint $table) {
            $table->float('lan')->nullable(false)->change();
            $table->float('long')->nullable(false)->change();
        });
    }
};