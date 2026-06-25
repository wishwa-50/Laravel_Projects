<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Hr\app\Models\HolidayType;
use Modules\Hr\app\Models\SalaryType;

class HolidayTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $holiday_types = [
            "Public",
            "Bank",
            "Poya Day",
            "Mercantile",
        ];

        foreach ($holiday_types as $item) {
            if (!HolidayType::where('name', $item)->exists()) {
                HolidayType::create([
                    'name' => $item,
                ]);
            }
        }
    }
}
