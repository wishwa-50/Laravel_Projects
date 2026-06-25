<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Hr\app\Models\Grade;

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
