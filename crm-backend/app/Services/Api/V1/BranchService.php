<?php

namespace App\Services\Api\V1;

use App\Models\Branch;


use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class BranchService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = Branch::query();
            $branchService = new QueryFilter();
            $branches = $branchService->apply($query, $filters)->get();

            return $branches;
        } catch (\Throwable $th) {
            Log::error('branches filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data, $photo = null): Branch
    {

        try {
            $branch = new Branch();
            $branch->name = $data['name'];
            $branch->code = $data['code'];
            $branch->address = $data['address'];
            $branch->telephone = $data['telephone'];
            $branch->branch_manager_id = $data['branch_manager_id'];
            $branch->save();
            return $branch;
        } catch (\Throwable $th) {
            Log::error('Branch creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(Branch $branch, array $data): Branch
    {
        try {

            $branch->update($data);
            $branch = Branch::find($branch->id);

            return $branch;
        } catch (\Throwable $th) {
            Log::error('Branch update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(Branch $branch): bool
    {
        try {
            return $branch->delete();
        } catch (\Throwable $th) {
            Log::error('Branch deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}
