<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DisbursementChargesCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['code' => '6030', 'account_name' => 'Document Charge Income', 'charge_category' => 'Agreement printing'],
            ['code' => '6031', 'account_name' => 'Admin Fee Income', 'charge_category' => 'Internal admin'],
            ['code' => '6032', 'account_name' => 'Valuation Fee Income', 'charge_category' => 'Asset valuation'],
            ['code' => '6033', 'account_name' => 'Investigation Fee Income', 'charge_category' => 'Risk checking'],
            ['code' => '6034', 'account_name' => 'Field Visit Fee Income', 'charge_category' => 'Officer visits'],
            ['code' => '6035', 'account_name' => 'Membership Fee Income', 'charge_category' => 'Group membership'],
            ['code' => '6036', 'account_name' => 'Loan Renewal Fee Income', 'charge_category' => 'Renewals'],
            ['code' => '6037', 'account_name' => 'Service Charge Income', 'charge_category' => 'Misc loan charge'],
            ['code' => '6038', 'account_name' => 'File Handling Fee Income', 'charge_category' => 'File processing'],
            ['code' => '6039', 'account_name' => 'Application Fee Income', 'charge_category' => 'Loan application'],
            ['code' => '6040', 'account_name' => 'Legal Service Fee Income', 'charge_category' => 'Legal prep'],
            ['code' => '6041', 'account_name' => 'Agreement Preparation Fee', 'charge_category' => 'Contract drafting'],
            ['code' => '6042', 'account_name' => 'Credit Assessment Fee', 'charge_category' => 'Credit scoring'],
            ['code' => '6043', 'account_name' => 'Risk Fund Contribution Income', 'charge_category' => 'Risk pool income'],
        ];

        foreach ($categories as $category) {
            DB::table('disbursement_charges_categories')->insert(array_merge($category, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
