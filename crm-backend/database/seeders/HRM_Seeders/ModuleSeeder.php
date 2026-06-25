<?php

namespace Database\Seeders\HRM_Seeders;

use App\Models\Module;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $modules = [
            ['name' => 'All', 'status' => 0],
            ['name' => 'HR', 'status' => 1],
        ];

        foreach ($modules as $moduleData) {
            Module::updateOrCreate(
                ['name' => $moduleData['name']],
                ['status' => $moduleData['status']]
            );
        }
    }
}
