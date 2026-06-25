<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('main_products', function (Blueprint $table) {
            $table->enum('status',['active','inactive'])->default('active')->after('main_product');
        });

        // Update specific records after adding the column
        DB::table('main_products')->whereIn('id', [1, 2, 3, 5])->update(['status' => 'inactive']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('main_products', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }

};

