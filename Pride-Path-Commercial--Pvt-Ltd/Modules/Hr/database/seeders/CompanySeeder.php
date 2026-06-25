<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Company;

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
