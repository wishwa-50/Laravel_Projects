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
        Schema::table('leasing_supplier_details', function (Blueprint $table) {
            $table->unsignedBigInteger('occupation_id')->nullable()->change();
            $table->string('cheque_name')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leasing_supplier_details', function (Blueprint $table) {
        });
    }
};
