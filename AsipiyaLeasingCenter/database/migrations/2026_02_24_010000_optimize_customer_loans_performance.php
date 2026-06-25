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
        Schema::table('customer_loans', function (Blueprint $table) {
            // Add Indexes for performance
            $table->index('branch_id');
            $table->index('route_id');
            $table->index('customer_id');
            $table->index('loan_status');
            $table->index('product_id');
            $table->index('created_date_time');

            // Add Pre-calculated fields
            $table->decimal('arrears_amount', 15, 2)->default(0.00)->after('total_balance');
            $table->decimal('today_due_amount', 15, 2)->default(0.00)->after('arrears_amount');
            $table->timestamp('last_calculated_at')->nullable()->after('today_due_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_loans', function (Blueprint $table) {
            $table->dropIndex(['branch_id']);
            $table->dropIndex(['route_id']);
            $table->dropIndex(['customer_id']);
            $table->dropIndex(['loan_status']);
            $table->dropIndex(['product_id']);
            $table->dropIndex(['created_date_time']);

            $table->dropColumn(['arrears_amount', 'today_due_amount', 'last_calculated_at']);
        });
    }
};
