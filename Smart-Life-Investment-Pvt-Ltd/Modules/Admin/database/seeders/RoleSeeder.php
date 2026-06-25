<?php

namespace Modules\Admin\database\seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'super_admin']);
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'executive']);
        Role::create(['name' => 'BM']);
        Role::create(['name' => 'RM']);
        Role::create(['name' => 'HOO']);
        Role::create(['name' => 'FDO']);

        // Role::first()->givePermissionTo(Permission::all());
        User::first()->assignRole(Role::first());
    }
}
