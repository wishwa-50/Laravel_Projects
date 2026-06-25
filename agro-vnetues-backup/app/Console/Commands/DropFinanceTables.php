<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DropFinanceTables extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'finance:drop-tables';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Drops all tables related to the Finance module without checking foreign key constraints';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Disabling foreign key checks...');
        DB::statement('SET FOREIGN_KEY_CHECKS = 0;');

        $this->info('Dropping Finance module tables...');
        $tables = [
            'finance_main_category_types',
            'finance_main_categorys',
            'finance_sub_categorys',
            'finance_charts_of_accounts',
            'finance_gl_transactions',
            'finance_suppliers',
            'finance_journal_entries_header',
            'finance_credit_debit_note_header',
            'finance_journal_entries_details',
            'finance_credit_debit_note_details',
            'finance_petty_cash',
            'finance_other_payments',
            'finance_supplier_payments',
            'finance_advance_payment',
            'finance_bank_transfers',
            'finance_customers',
            'finance_other_receipt',
            'finance_products',
            'finance_purchase_orders_header',
            'finance_purchase_orders_details',
            'finance_goods_received_note_header',
            'finance_goods_received_note_details',
            'finance_stock_adjust_in_header',
            'finance_stock_adjust_in_details',
            'finance_fixed_asset_main',
            'finance_fixed_asset_sub',
            'finance_fixed_asset',
            'finance_goods_transfer_note_header',
            'finance_goods_transfer_note_details',
            'finance_goods_return_note_header',
            'finance_goods_return_note_details',
            'finance_bank_reconciliations',
            'finance_payment_returns',
            'finance_product_stocks',
            'finance_product_stock_histories',
            'finance_categories',
            'finance_petty_cash_reimbursement_headers',
            'finance_petty_cash_reimbursement_details',
            'finance_branch_to_branch_gl_accounts',
            'finance_entry_posting_categories',
            'finance_petty_cash_payments',
            'finance_gl_transaction_categories',
            'finance_depreciation_schedules',
            'finance_petty_cash_headers',
            'finance_petty_cash_details',
            'finance_journal_entry_approvals',
            'finance_journal_entry_reverses',
            'finance_other_payment_headers',
            'finance_other_payment_details',
            'finance_fixed_asset_disposals',
            'finance_notes',
            'finance_note_gl_accounts',
            'finance_report_masters',
            'finance_report_details',
            'finance_audit_trails',
            'finance_shipping_methods',
            'finance_terms_of_payments',
            'finance_reason_categories',
            'finance_invoices',
            'finance_invoice_details',
            'finance_customer_receipts',
            'finance_customer_receipt_details',
            'finance_other_receipt_details',
            'finance_other_charges',
            'finance_cutomer_receipt_other_charge_details',
            'finance_supplier_payment_details',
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
        DB::table('migrations')->where('migration', 'like', '%_finance_%')->delete();
        DB::table('migrations')->where('migration', 'like', '2024_08_23_013752_add_approve_status_column_to_other_tables')->delete();
        DB::table('migrations')->where('migration', 'like', '2024_08_22_094051_add_approve_status_column_to_all_table')->delete();
        DB::table('migrations')->where('migration', 'like', '2024_09_04_122330_add_payment_method_to_payment_tables')->delete();
        DB::table('migrations')->where('migration', 'like', '2024_08_23_094428_add_ref_no_column_to_goods_related_note_tables')->delete();

        $this->info('Enabling foreign key checks...');
        DB::statement('SET FOREIGN_KEY_CHECKS = 1;');

        $this->info('All specified Finance module tables have been dropped.');
        $this->info('Migration records for Finance module have been deleted.');

        return 0;
    }
}
