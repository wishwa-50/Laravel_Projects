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
                    'guard_name' => 'sanctum',
                ]);
            }

            // Create role and sync permissions
            $role = Role::updateOrCreate(['name' => 'Super Admin', 'guard_name' => 'sanctum']);
            Role::updateOrCreate(['name' => "Branch Manager" , "guard_name" => "sanctum"]);

            $role->syncPermissions(array_map(fn ($p) => $p->value, EnumsPermission::cases()));

            $user = User::updateOrCreate(['email' => 'admin@system.com'], [
                'name' => 'System User',
                'password' => bcrypt('123'),
                'mobile_no' => '1234567890',
                'nic' => '123456789V',
                'address' => 'System Address',
                'branch_id' => null,
                'photo' => null,

            ]);

            $user->assignRole($role->name);
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}
