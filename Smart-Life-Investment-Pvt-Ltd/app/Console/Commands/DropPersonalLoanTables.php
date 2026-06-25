<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DropPersonalLoanTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'personal-loan:drop-tables';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Drops all tables related to the PersonalLoan module without checking foreign key constraints';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Disabling foreign key checks...');
        DB::statement('SET FOREIGN_KEY_CHECKS = 0;');

        $this->info('Dropping PersonalLoan module tables...');
        $tables = [
            'personal_loan_products',
            'personal_loan_product_has_periods',
            'personal_loan_product_has_charges',
            'personal_loan_loan_codes',
            'personal_loan_facility_details',
            'personal_loan_family_details',
            'personal_loan_facility_has_bank_details',
            'personal_loan_compulsory_savings',
            'personal_loan_credit_evaluations',
            'personal_loan_customer_other_incomes',
            'personal_loan_customer_loan_details',
            'personal_loan_customer_credit_card_details',
            'personal_loan_customer_other_expenses',
            'personal_loan_facility_has_guarantors',
            'personal_loan_routes',
            'personal_loan_facility_has_charges',
            'personal_loan_facility_approvals',
            'personal_loan_facility_has_charges',
            'personal_loan_facility_approvals',
            'personal_loan_payments',
            'personal_loan_payment_transaction_summeries',
            'personal_loan_paid_capital_interests',
            'personal_loan_over_payments',
            'personal_loan_data_sheets',
            'personal_loan_facility_has_activations',
            'personal_loan_fdos',
            'personal_loan_facility_charges',
            'personal_loan_day_ends',
            'personal_loan_product_has_savings',
            'personal_loan_pdc_securities',
            'personal_loan_skip_due_dates',
            'personal_loan_settlement_and_rebates',
            'personal_loan_default_write_offs',
            'personal_loan_pos_payments',
            'personal_loan_re_shedules',
            'personal_loan_reports'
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
        DB::table('migrations')->where('migration', 'like', '%personal_loan_%')->delete();

        $this->info('Enabling foreign key checks...');
        DB::statement('SET FOREIGN_KEY_CHECKS = 1;');

        $this->info('All specified PersonalLoan module tables have been dropped.');
        $this->info('Migration records for PersonalLoan module have been deleted.');

        return 0;
    }
}
