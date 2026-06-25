<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Hr\app\Models\FileType;

class FileTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            "Resume",
            "National ID or Driving Licence or Passport",
            "Birth Certificate",
            "Marriage certificate",
            "NIC (Spouse)",
            "Service Letters",
            "Police Clearance",
            "GS Certificate",
            "Educational Qualifications",
            "Professional Qualification",
            "Bank details document",
            "Surety Bond",
            "Letter of Appointment",
            "Confirmation recommendation and Confirmation Letter",
            "Transfer Letters",
            "Increment Letters",
            "Promotion Letters",
            "Performance Evaluation",
            "Maternity Leave",
            "Disciplinary documents",
            "Vaccination card",
            "Resignation Letter",
            "Resignation Withdrawal",
            "Exit Clearance Form",
            "Exit Interview",
            "AAF Service Letter",
            "Application",
            "Employee Survey",
            "Medical Insurance",
            "Any other letters",
        ];
        
        foreach ($data as $item) {
            if (!FileType::where('name', $item)->exists()) {
                FileType::create([
                    'name' => $item,
                ]);
            }
        }
        
    }
}
