<?php

namespace App\Services\Api\V1;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class RoleService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = Role::query();
            $roleService = new QueryFilter();
            $roles = $roleService->apply($query, $filters)->get();

            return $roles;
        } catch (\Throwable $th) {
            Log::error('roles filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): Role
    {
        try {

            $role = Role::create([
                'name' => $data['name'],
                'guard_name' => 'sanctum',
            ]);
            $permissions = Permission::whereIn('id', $data['permissions'])
                ->where('guard_name', 'sanctum')
                ->get();
            $role->syncPermissions($permissions);
            return $role;

        } catch (\Throwable $th) {
            Log::error('Role creation failed', ['error' => $th]);
            throw $th;

        }
    }

    public function update(Role $role, array $data): Role
    {
        try {
            $role->update($data);
            $role = Role::find($role->id);
            $permissions = Permission::whereIn('id', $data['permissions'])->get();
            $role->syncPermissions($permissions);

            return $role;
        } catch (\Throwable $th) {
            Log::error('Role update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(Role $role): Role
    {
        try {
            $role = Role::find($role->id);
            DB::statement('DELETE FROM roles WHERE id = ?', [$role->id]);
            return $role;
        } catch (\Throwable $th) {
            Log::error('Role deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}
