<?php

namespace Database\Seeders\HRM_Seeders;

use App\Models\HRM\Grade;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $grades = [
            "AGM",
            "Senoir Manager",
            "Manager",
            "Asssistant Manager",
            "Senior Executive",
            "Executive",
            "Junior Executive",
            "Assistant",
            "Trainee",
        ];

        foreach ($grades as $item) {
            if (!Grade::where('name', $item)->exists()) {
                Grade::create([
                    'name' => $item,
                    'company_id' => 1,
                    'status' => true,
                    'created_by' => 1,
                ]);
            }
        }
    }
}
