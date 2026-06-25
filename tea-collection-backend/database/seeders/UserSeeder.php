<?php

namespace Database\Seeders;

use App\Enums\Permission as EnumsPermission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::beginTransaction();
        try {
            foreach (EnumsPermission::cases() as $permission) {
                Permission::updateOrCreate([
                    'name' => $permission->value,
                    'guard_name' => 'web',
                ]);
            }

            // Create role and sync permissions
            $role = Role::updateOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
            $role->syncPermissions(array_map(fn ($p) => $p->value, EnumsPermission::cases()));

            $user = User::updateOrCreate(['email' => 'admin@sytem.com'], [
                'name' => 'System User',
                'password' => bcrypt('123'),
            ]);

            $user->assignRole($role->name);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}
