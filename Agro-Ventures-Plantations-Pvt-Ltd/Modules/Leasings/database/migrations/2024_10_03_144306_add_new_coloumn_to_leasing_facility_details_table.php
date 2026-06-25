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
        Schema::table('leasing_facility_details', function (Blueprint $table) {
            $table->float('commission_rate')->after('commission_amount_capitalize')->default(2);
            $table->enum('reminder_type', ['reminder_1', 'reminder_2', 'reminder_3', 'termination'])->nullable();
            $table->enum('po_print_status',['pending','printed'])->after('commission_amount_capitalize')->default('pending');
            $table->enum('agreement_status',['pending','printed'])->after('commission_amount_capitalize')->default('pending');
            $table->enum('cr_book_status',['pending','updated'])->after('commission_amount_capitalize')->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leasing_facility_details', function (Blueprint $table) {

        });
    }
};
