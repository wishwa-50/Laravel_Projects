<?php

namespace Database\Seeders\HRM_Seeders;

use App\Models\HRM\InterviewType;
use Illuminate\Database\Seeder;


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
