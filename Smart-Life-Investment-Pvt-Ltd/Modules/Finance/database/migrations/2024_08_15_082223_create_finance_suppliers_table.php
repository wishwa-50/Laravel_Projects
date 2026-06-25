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
        Schema::create('finance_suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name',100);
            $table->string('pv_nic_no',20)->nullable(false);
            $table->string('address',200)->nullable(false);
            $table->unsignedBigInteger('gl_id');
            $table->string('contact_no',20)->nullable(false);
            $table->string('e_mail',100)->nullable(true);
            $table->integer('created_by')->unsigned()->nullable(true);
            $table->integer('updated_by')->nullable(true);
            $table->integer('deleted_by')->nullable(true);
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('gl_id')->references('id')->on('finance_charts_of_accounts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_suppliers');
    }
};
