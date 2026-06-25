<?php

namespace App\Services\Api\V1;

use App\Models\User;
use App\Traits\ImageSaveTrait;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use UdaraWeerasinghe\QueryFilter\QueryFilter;

class UserService
{
    use ImageSaveTrait;

    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
                ['field' => 'id', 'operator' => '=', 'value' => $filter[''] ?? null],
            ];
            $query = User::active();

            $UserService = new QueryFilter;

            $users = $UserService->apply($query, $filters)->get();

            return $users;
        } catch (\Throwable $th) {
            Log::error('User filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): User
    {
        try {
            if ($data['profile_photo_path']) {
                $data['profile_photo_path'] = $this->save_image($data['profile_photo_path'], 'profile_photo', null);
            }

            if (isset($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }
            $user = User::create($data);

            $role = Role::where('id', $data['role_id'])->get();

            $user->assignRole($role);

            return $user->load('designation', 'warehouses');
        } catch (\Throwable $th) {
            Log::error('User creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(User $user, array $data): User
    {
        try {

            if ($data['profile_photo_path']) {
                $data['profile_photo_path'] = $this->save_image($data['profile_photo_path'], 'profile_photo', $user->profile_photo_path);
            }

            if (isset($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            }

            $user->update($data);
            $user = User::find($user->id);

            $role = Role::where('id', $data['role_id'])->get();

            $user->syncRoles($role);

            return $user;
        } catch (\Throwable $th) {
            Log::error('User update failed', ['error' => $th]);
            throw $th;
        }
    }

    public function delete(User $user): bool
    {
        try {
            return $user->delete();
        } catch (\Throwable $th) {
            Log::error('User deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}
