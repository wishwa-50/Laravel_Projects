<?php

namespace App\Services\Api\V1;

use App\Models\BranchManager;
use App\Models\User;


use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Traits\SaveImageTrait;


class UserService
{
    use SaveImageTrait;
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
                ['field' => 'address', 'operator' => 'like', 'type' => 'or', 'value' => $filter['address'] ?? null],
                ['field' => 'nic', 'operator' => '=', 'value' => $filter['nic'] ?? null],
                ['field' => 'mobile_no', 'operator' => '=', 'value' => $filter['mobile_no'] ?? null],
                ['field' => 'email', 'operator' => '=', 'value' => $filter['email'] ?? null],
                ['field' => 'branch_id', 'operator' => '=', 'value' => $filter['branch_id'] ?? null],
            ];

            $query = User::query();
            $userService = new QueryFilter();
            $users = $userService->apply($query, $filters)->get();

            return $users;
        } catch (\Throwable $th) {
            Log::error('users filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data, $photo = null): User
    {

        try {
            // if ($photo) {
            //     $imagePath = $photo->store('profile_photo', 'public');
            //     $imageUrl = asset('storage/' . $imagePath);
            // } else {
            //     $imageUrl = asset('build/images/users/avatar-2.jpg');
            // }

            if (!empty($data['photo'])) {
                $imageUrl = $this->saveBase64Image($data['photo'], 'profile_photo');
            } else {
                $imageUrl = asset('build/images/users/avatar-2.jpg');
            }

            $user = new User();
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->mobile_no = $data['mobile_no'];
            $user->nic = $data['nic'];
            $user->address = $data['address'];
            $user->branch_id = $data['branch_id'];
            $user->photo = $imageUrl;
            $user->password = Hash::make($data['password']);
            $user->created_by = auth()->id();
            $user->save();
            $user->assignRole($data['role']);

            if ($data['role'] == 'Branch Manager' && empty($data['banch_id'])) {
                $branchManager = new BranchManager();
                $branchManager->name = $data['name'];
                $branchManager->email = $data['email'];
                $branchManager->mobile_no = $data['mobile_no'];
                $branchManager->nic = $data['nic'];
                $branchManager->address = $data['address'];
                $branchManager->status = 'active';
                $branchManager->created_by = auth()->id();
                $branchManager->save();
            }

            return $user;
        } catch (\Throwable $th) {
            Log::error('User creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(User $user, array $data): User
    {
        try {

            if (!empty($data['photo'])) {
                $data['photo'] = $this->saveBase64Image($data['photo'], 'profile_photo');
            }
            else {
                $data['photo'] = $user->photo;
            }

            $user->update($data);
            $user->syncRoles($data['role']);
            $user = User::find($user->id);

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
