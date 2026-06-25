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
        Schema::table('app_settings', function (Blueprint $table) {
            // Field level visibility (Inputs)
            $table->boolean('lc_show_product')->default(true)->after('loan_creation_show_product_details');
            $table->boolean('lc_show_product_item')->default(true)->after('lc_show_product');
            $table->boolean('lc_show_loan_amount')->default(true)->after('lc_show_product_item');
            $table->boolean('lc_show_loan_period')->default(true)->after('lc_show_loan_amount');
            $table->boolean('lc_show_interest_rate')->default(true)->after('lc_show_loan_period');
            $table->boolean('lc_show_collection_period')->default(true)->after('lc_show_interest_rate');
            $table->boolean('lc_show_config_grid')->default(true)->after('lc_show_collection_period');
            $table->boolean('lc_show_item_info')->default(true)->after('lc_show_config_grid');

            // Summary level visibility
            $table->boolean('lc_show_summary_capital')->default(true)->after('lc_show_item_info');
            $table->boolean('lc_show_summary_interest')->default(true)->after('lc_show_summary_capital');
            $table->boolean('lc_show_summary_sub_total')->default(true)->after('lc_show_summary_interest');
            $table->boolean('lc_show_summary_installment_charges')->default(true)->after('lc_show_summary_sub_total');
            $table->boolean('lc_show_summary_saving')->default(true)->after('lc_show_summary_installment_charges');
            $table->boolean('lc_show_summary_net_total')->default(true)->after('lc_show_summary_saving');
            $table->boolean('lc_show_summary_installment_amount')->default(true)->after('lc_show_summary_net_total');
            $table->boolean('lc_show_summary_disbursement_charges')->default(true)->after('lc_show_summary_installment_amount');
            $table->boolean('lc_show_summary_disbursement_net')->default(true)->after('lc_show_summary_disbursement_charges');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('app_settings', function (Blueprint $table) {
            $table->dropColumn([
                'lc_show_product',
                'lc_show_product_item',
                'lc_show_loan_amount',
                'lc_show_loan_period',
                'lc_show_interest_rate',
                'lc_show_collection_period',
                'lc_show_config_grid',
                'lc_show_item_info',
                'lc_show_summary_capital',
                'lc_show_summary_interest',
                'lc_show_summary_sub_total',
                'lc_show_summary_installment_charges',
                'lc_show_summary_saving',
                'lc_show_summary_net_total',
                'lc_show_summary_installment_amount',
                'lc_show_summary_disbursement_charges',
                'lc_show_summary_disbursement_net'
            ]);
        });
    }
};
