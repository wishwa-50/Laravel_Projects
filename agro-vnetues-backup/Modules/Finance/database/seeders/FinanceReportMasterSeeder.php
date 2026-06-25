<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Modules\Finance\app\Models\FinanceReportMaster;

class FinanceReportMasterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('public/database/finance/reportMaster.json');

        if (File::exists($jsonPath)) {
            $json = File::get($jsonPath);
            $financeReportMasters = json_decode($json, true);

            foreach ($financeReportMasters as $financeReportMaster) {
                FinanceReportMaster::firstOrCreate(
                    [
                        'id' => $financeReportMaster['id'],
                    ],
                    [
                        'report_name' => $financeReportMaster['report_name'],
                        'report_type' => $financeReportMaster['report_type'],
                        'report_category' => $financeReportMaster['report_category'],
                        'created_by' => $financeReportMaster['created_by'],
                    ]
                );
            }

            $this->command->info('FinanceReportMasterSeeder: Seeding completed successfully.');
        } else {
            $this->command->error("The file does not exist at path: {$jsonPath}");
        }
    }
}
