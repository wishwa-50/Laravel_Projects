<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Modules\Finance\app\Models\FinanceReportDetail;

class FinanceReportDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = base_path('public/database/finance/reportDetails.json');

        if (File::exists($jsonPath)) {
            $json = File::get($jsonPath);
            $financeReportDetails = json_decode($json, true);

            foreach ($financeReportDetails as $financeReportDetail) {
                FinanceReportDetail::firstOrCreate(
                    [
                        'id' => $financeReportDetail['id'],
                    ],
                    [
                        'report_id' => $financeReportDetail['report_id'],
                        'category_id' => $financeReportDetail['category_id'],
                        'gl_id' => $financeReportDetail['gl_id'],
                        'note_no' => $financeReportDetail['note_no'],
                    ]
                );
            }

            $this->command->info('FinanceReportDetailSeeder: Seeding completed successfully.');
        } else {
            $this->command->error("The file does not exist at path: {$jsonPath}");
        }
    }
}
