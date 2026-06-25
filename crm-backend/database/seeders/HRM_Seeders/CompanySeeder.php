<?php

namespace Database\Seeders\HRM_Seeders;
use App\Models\HRM\Company;
use Illuminate\Database\Seeder;


class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $companies = [
            ['name' => 'All', 'status' => 0],
            ['name' => 'Company A', 'status' => 1],
        ];

        foreach ($companies as $companyData) {
            Company::updateOrCreate(
                ['name' => $companyData['name']],
                ['status' => $companyData['status']]
            );
        }
    }
}
