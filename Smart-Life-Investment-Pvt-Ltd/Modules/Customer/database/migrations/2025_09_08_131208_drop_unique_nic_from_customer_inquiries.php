<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Admin\app\Models\Titles;

return new class extends Migration
{
    public function up(): void
    {
        $index = DB::table('INFORMATION_SCHEMA.STATISTICS')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where('TABLE_NAME', 'customer_inquiries')
            ->where('COLUMN_NAME', 'nic')
            ->where('NON_UNIQUE', 0)
            ->value('INDEX_NAME');

        if ($index) {
            DB::statement("ALTER TABLE customer_inquiries DROP INDEX `$index`");
        }
    }

    public function down(): void
    {
        Schema::table('customer_inquiries', function (Blueprint $table) {
            $table->unique('nic');
        });
    }
};



