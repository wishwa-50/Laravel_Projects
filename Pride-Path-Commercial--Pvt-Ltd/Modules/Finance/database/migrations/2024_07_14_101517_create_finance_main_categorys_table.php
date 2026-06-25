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
        Schema::create('finance_main_categorys', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('main_category_type_id');
            $table->string('name',150);
            $table->integer('created_by')->unsigned()->nullable(true);
            $table->integer('updated_by')->nullable(true);
            $table->integer('deleted_by')->nullable(true);
            $table->softDeletes();
            $table->timestamps();
            $table->foreign('main_category_type_id')->references('id')->on('finance_main_category_types');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finance_main_categorys');
    }
};
