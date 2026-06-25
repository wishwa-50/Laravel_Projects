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
        Schema::create('cheque_book_registries', function (Blueprint $table) {
            $table->id();
            $table->integer('bank_id');
            $table->integer('bank_branch_id');
            $table->integer('account_id');
            $table->string('cheque_no',25);
            $table->boolean('status')->default(true);
            $table->timestamp('status_at')->useCurrent();
            $table->integer('created_by')->unsigned();
            $table->integer('updated_by')->nullable(true);
            $table->integer('deleted_by')->nullable(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cheque_book_registries');
    }
};
