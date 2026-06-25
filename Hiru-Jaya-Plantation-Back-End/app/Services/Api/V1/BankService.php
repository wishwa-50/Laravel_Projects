<?php

namespace App\Services\Api\V1;

use App\Models\Bank;


use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class BankService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = Bank::query();
            $bankService = new QueryFilter();
            $banks = $bankService->apply($query, $filters)->get();

            return $banks;
        } catch (\Throwable $th) {
            Log::error('banks filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): Bank
    {

        try {
            $bank = new Bank();
            $bank->name = $data['name'];
            $bank->code = $data['code'];
            $bank->save();
            return $bank;
        } catch (\Throwable $th) {
            Log::error('Bank creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(Bank $bank, array $data): Bank
    {
        try {

            $bank->update($data);
            $bank = Bank::find($bank->id);

            return $bank;
        } catch (\Throwable $th) {
            Log::error('Bank update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(Bank $bank): bool
    {
        try {
            return $bank->delete();
        } catch (\Throwable $th) {
            Log::error('Bank deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}
