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
        Schema::create('seizers', function (Blueprint $table) {
            $table->id();
            $table->string('nic_pass_dl_br')->unique();
            $table->enum('seizer_type',['company','personal']);
            $table->string('name');
            $table->string('address');
            $table->string('mobile_no');
            $table->string('landline_no');
            $table->string('remark', 500)->nullable(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seizers');
    }
};
