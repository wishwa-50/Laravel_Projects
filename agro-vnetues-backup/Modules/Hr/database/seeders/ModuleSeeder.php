<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Admin\app\Models\Module;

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
