<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration 
{
    public function up(): void
    {
        Schema::create('introducers', function (Blueprint $table) {
            $table->id();

            $table->enum('introducer_type', ['Individual', 'Agency'])->default('Individual');
            $table->string('name')->nullable();
            $table->string('registration_no')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('primary_contact', 20)->nullable();
            $table->string('secondary_contact', 20)->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->decimal('commission_rate', 8, 2)->default(0);
            $table->text('bank_details')->nullable();
            $table->text('remarks')->nullable();
            $table->boolean('status')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('introducers');
    }
};
