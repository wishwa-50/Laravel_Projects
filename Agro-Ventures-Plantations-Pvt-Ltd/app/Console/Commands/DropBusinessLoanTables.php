<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DropBusinessLoanTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'business-loan:drop-tables';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Drops all tables related to the BusinessLoan module without checking foreign key constraints';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Disabling foreign key checks...');
        DB::statement('SET FOREIGN_KEY_CHECKS = 0;');

        $this->info('Dropping BusinessLoan module tables...');
        $tables = [
            'business_loan_products',
            'business_loan_product_has_periods',
            'business_loan_product_has_charges',
            'business_loan_loan_codes',
            'business_loan_facility_details',
            'business_loan_family_details',
            'business_loan_facility_has_bank_details',
            'business_loan_compulsory_savings',
            'business_loan_credit_evaluations',
            'business_loan_customer_other_incomes',
            'business_loan_customer_loan_details',
            'business_loan_customer_credit_card_details',
            'business_loan_customer_other_expenses',
            'business_loan_facility_has_guarantors',
            'business_loan_routes',
            'business_loan_facility_has_charges',
            'business_loan_facility_approvals',
            'business_loan_facility_has_charges',
            'business_loan_facility_approvals',
            'business_loan_payments',
            'business_loan_payment_transaction_summeries',
            'business_loan_paid_capital_interests',
            'business_loan_over_payments',
            'business_loan_data_sheets',
            'business_loan_facility_has_activations',
            'business_loan_fdos',
            'business_loan_facility_charges',
            'business_loan_day_ends',
            'business_loan_product_has_savings',
            'business_loan_pdc_securities',
            'business_loan_skip_due_dates',
            'business_loan_settlement_and_rebates',
            'business_loan_default_write_offs',
            'business_loan_pos_payments',
            'business_loan_re_shedules',
            'business_loan_facility_cancels',
            'business_loan_payment_cancels',
            'business_loan_single_facility_actives',
            'business_loan_customer_follow_ups',
            'business_loan_product_gl_mappings',
            'business_loan_charges_cancels',
            'business_loan_reminder_letters',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                Schema::drop($table);
                $this->info("Dropped table: $table");
            } else {
                $this->warn("Table $table does not exist.");
            }
        }

        $this->info('Cleaning up the migrations table...');
        DB::table('migrations')->where('migration', 'like', '%business_loan_%')->delete();

        $this->info('Enabling foreign key checks...');
        DB::statement('SET FOREIGN_KEY_CHECKS = 1;');

        $this->info('All specified BusinessLoan module tables have been dropped.');
        $this->info('Migration records for BusinessLoan module have been deleted.');

        return 0;
    }
}
