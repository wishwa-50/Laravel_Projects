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
        Schema::table('product_has_charges', function (Blueprint $table) {
            $table->string('value_type')->nullable()->after('amount');
            $table->string('charges_type')->nullable()->after('value_type');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_has_charges', function (Blueprint $table) {
            $table->dropColumn('value_type');
            $table->dropColumn('charges_type');
        });
    }
};
