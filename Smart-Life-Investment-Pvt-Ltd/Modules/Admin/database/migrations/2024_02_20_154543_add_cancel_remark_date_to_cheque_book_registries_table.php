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
        Schema::table('cheque_book_registries', function (Blueprint $table) {
            $table->string('cancel_comment')->after('status')->nullable();
            $table->integer('cancel_user')->after('cancel_comment')->nullable();
            $table->string('reactive_comment')->after('cancel_user')->nullable();
            $table->integer('reactive_user')->after('reactive_comment')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cheque_book_registries', function (Blueprint $table) {
            $table->dropColumn('cancel_comment');
            $table->dropColumn('cancel_user');
            $table->dropColumn('reactive_comment');
            $table->dropColumn('reactive_user');
        });
    }
};
