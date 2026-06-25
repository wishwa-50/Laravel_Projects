<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $roles = [
            ['name' => 'Super Admin', 'guard_name' => 'sanctum'],
            ['name' => 'Admin', 'guard_name' => 'sanctum'],
            ['name' => 'Branch Manager', 'guard_name' => 'sanctum'],
        ];
        
        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['name' => $roleData['name']],
                ['guard_name' => $roleData['guard_name']]
            );
        }

    }
}
