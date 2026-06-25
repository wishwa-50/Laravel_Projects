<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::create('seizers', function (Blueprint $table) {
            $table->id();

            $table->enum('seizer_type', ['Company', 'Personal'])->default('Personal');

            $table->string('company_name')->nullable();
            $table->string('company_registration')->nullable();
            $table->string('company_contact_no', 20)->nullable();

            $table->string('NIC', 20)->nullable();
            $table->string('seizer_contact_no', 20)->nullable();
            $table->string('mobile_no', 20)->nullable();

            $table->text('address')->nullable();
            $table->text('remarks')->nullable();

            $table->boolean('status')->default(true);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seizers');
    }
};
