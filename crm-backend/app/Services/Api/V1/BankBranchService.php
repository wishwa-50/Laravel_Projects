<?php

namespace App\Services\Api\V1;

use App\Models\BankBranch;


use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class BankBranchService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = BankBranch::query();
            $bankbranchService = new QueryFilter();
            $bankbranches = $bankbranchService->apply($query, $filters)->get();

            return $bankbranches;
        } catch (\Throwable $th) {
            Log::error('bankbranches filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): BankBranch
    {

        try {

            $bankbranch = new BankBranch();
            $bankbranch->name = $data['name'];
            $bankbranch->code = $data['code'];
            $bankbranch->bank_id = $data['bank_id'];
            $bankbranch->save();


            return $bankbranch;
        } catch (\Throwable $th) {
            dd($th);
            Log::error('Bank Branch creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(BankBranch $bankbranch, array $data): BankBranch
    {
        try {

            $bankbranch->update($data);
            $bankbranch = BankBranch::find($bankbranch->id);

            return $bankbranch;
        } catch (\Throwable $th) {
            Log::error('Bank Branch update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(BankBranch $bankbranch): bool
    {
        try {
            return $bankbranch->delete();
        } catch (\Throwable $th) {
            Log::error('Bank Branch deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}
