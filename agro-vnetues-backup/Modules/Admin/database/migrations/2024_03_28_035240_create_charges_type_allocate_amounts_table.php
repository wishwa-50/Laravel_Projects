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
        Schema::create('charges_type_allocate_amounts', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('product')->unsigned();
            $table->bigInteger('charges_type')->unsigned();
            $table->string('pay_method',50);
            $table->float('amount', 11, 2)->default(0.00);
            $table->bigInteger('created_by')->unsigned();
            $table->bigInteger('updated_by')->unsigned()->nullable(true)->default(null);
            $table->bigInteger('deleted_by')->unsigned()->nullable(true)->default(null);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('charges_type_allocate_amounts');
    }
};
