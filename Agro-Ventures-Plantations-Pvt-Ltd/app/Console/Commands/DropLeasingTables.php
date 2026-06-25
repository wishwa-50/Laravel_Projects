<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DropLeasingTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leasing:drop-tables';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Drops all tables related to the Leasing module without checking foreign key constraints';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Disabling foreign key checks...');
        DB::statement('SET FOREIGN_KEY_CHECKS = 0;');

        $this->info('Dropping Leasing module tables...');
        $tables = [
            'leasing_products',
            'leasing_product_has_periods',
            'leasing_product_has_charges',
            'leasing_loan_codes',
            'leasing_facility_has_guarantors',
            'leasing_facility_details',
            'leasing_family_details',
            'leasing_supplier_details',
            'leasing_credit_evaluations',
            'leasing_customer_other_incomes',
            'leasing_customer_loan_details',
            'leasing_customer_other_expenses',
            'leasing_customer_credit_card_details',
            'leasing_vehicle_details',
            'leasing_introducer_details',
            'leasing_p_d_c_securities',
            'leasing_has_bank_details',
            'leasing_facility_has_charges',
            'leasing_p_d_c_security_has_cheques',
            'leasing_cheque_defines',
            'leasing_c_r_updates',
            'leasing_facility_approvals',
            'leasing_data_sheets',
            'leasing_facility_charges',
            'leasing_facility_has_activations',
            'leasing_has_f_d_os',
            'leasing_cheque_define_has_payees',
            'leasing_skip_due_dates',
            'leasing_default_write_offs',
            'leasing_customer_followups',
            'leasing_payments',
            'leasing_paid_capital_interests',
            'leasing_over_payments',
            'leasing_day_ends',
            'leasing_payment_transaction_summeries',
            'leasing_yard_check_lists',
            'leasing_yard_has_facilities',
            'leasing_settlement_and_rebates',
            'leasing_yard_lights_check_lists',
            'leasing_yard_devices_check_lists',
            'leasing_yard_wheels_check_lists',
            'leasing_yard_tools_check_lists',
            'leasing_yard_fittings_check_lists',
            'leasing_yard_tractor_details_check_lists',
            'leasing_yard_facility_approvals',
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
        DB::table('migrations')->where('migration', 'like', '%leasing%')->delete();

        $this->info('Enabling foreign key checks...');
        DB::statement('SET FOREIGN_KEY_CHECKS = 1;');

        $this->info('All specified Leasing module tables have been dropped.');
        $this->info('Migration records for Leasing module have been deleted.');

        return 0;
    }
}
