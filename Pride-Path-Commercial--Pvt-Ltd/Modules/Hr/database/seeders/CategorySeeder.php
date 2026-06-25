<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Hr\app\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            "Contract",
            "Trainee",
            "Probationer",
            "Permanent",
        ];

        foreach ($categories as $item) {
            if (!Category::where('name', $item)->exists()) {
                Category::create([
                    'name' => $item,
                    'company_id' => 1,
                    'status' => true,
                    'created_by' => 1,
                ]);
            }
        }
    }
}
