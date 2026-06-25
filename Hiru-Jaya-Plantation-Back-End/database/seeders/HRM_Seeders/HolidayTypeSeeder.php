<?php

namespace Database\Seeders\HRM_Seeders;

use App\Models\HRM\HolidayType;
use Illuminate\Database\Seeder;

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
