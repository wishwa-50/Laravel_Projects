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
        Schema::create('commission_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('proposal_id');
                $table->foreign('proposal_id')->references('id')->on('proposals');

            $table->unsignedBigInteger('sales_person_has_hierarchy_id');
                $table->foreign('sales_person_has_hierarchy_id')->references('id')->on('sales_person_has_hierarchy');

            $table->decimal('commission_amount',10,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commission_reports');
    }
};
