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
        Schema::create('leave_approvals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('leave_application_id');
            $table->enum('status', ['pending', 'approved', 'rejected', 'pending cancel', 'approved cancel', 'rejected cancel']);
            $table->unsignedBigInteger('status_by');
            $table->text('reason')->nullable();
            $table->foreign('leave_application_id')->references('id')->on('leave_applications');
            $table->foreign('status_by')->references('id')->on('users');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_approvals');
    }
};
