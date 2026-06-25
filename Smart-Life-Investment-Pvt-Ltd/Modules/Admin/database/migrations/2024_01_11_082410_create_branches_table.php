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
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->integer('province_id')->unsigned();
            $table->integer('district_id')->unsigned();
            $table->integer('city_id')->unsigned();
            $table->string('code')->unique();
            $table->string('name');
            $table->unsignedBigInteger('branch_manager_id')->nullable(true);
            $table->foreign('branch_manager_id')
                ->references('id')
                ->on('users');
            $table->string('contact_no');
            $table->float('latitude')->nullable(true);
            $table->float('longitude')->nullable(true);
            $table->longText('address');
            $table->integer('created_by')->unsigned()->nullable();
            $table->integer('updated_by')->nullable(true);
            $table->integer('deleted_by')->nullable(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};
