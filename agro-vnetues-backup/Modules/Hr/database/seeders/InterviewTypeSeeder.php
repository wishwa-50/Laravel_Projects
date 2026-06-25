<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Hr\app\Models\InterviewType;

class InterviewTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            "Structured",
            "Unstructured",
            "Behavioral",
            "Technical",
            "Panel",
            "Group",
            "Case Study",
            "Video",
            "Phone",
            "Assessment",
            "Informational",
            "Competency",
        ];

        foreach ($types as $item) {
            if (!InterviewType::where('name', $item)->exists()) {
                InterviewType::create([
                    'name' => $item,
                    'created_by' => 1,
                ]);
            }
        }
    }
}
