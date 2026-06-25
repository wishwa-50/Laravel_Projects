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
        Schema::create('approval_levels', function (Blueprint $table) {
            $table->id();
            $table->string('type', 45)->nullable()->comment('inside branch, head office, branch account center, head office account center');
            $table->string('level_no', 45)->nullable();
            $table->unsignedBigInteger('approval_process_map_id');
            $table->softDeletes();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('approval_process_map_id')->references('id')->on('loan_approval_processes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_levels');
    }
};
