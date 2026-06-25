<?php

namespace App\Services\Api\V1;

use App\Models\BankAccount;


use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class BankAccountService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'account_number', 'operator' => 'like', 'type' => 'or', 'value' => $filter['account_number'] ?? null],
            ];

            $query = BankAccount::query();
            $bankaccountService = new QueryFilter();
            $bankaccounts = $bankaccountService->apply($query, $filters)->get();

            return $bankaccounts;
        } catch (\Throwable $th) {
            Log::error('bankaccounts filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): BankAccount
    {

        try {
            //dd($data);
            $bankaccount = new BankAccount();
            $bankaccount->bank_id = $data['bank_id'];
            $bankaccount->bank = $data['bank_id'];
            $bankaccount->bank_code = $data['bank_code'];
            $bankaccount->bank_branch_id = $data['bank_branch_id'];
            $bankaccount->bank_branch_code = $data['bank_branch_code'];
            $bankaccount->account_type = $data['account_type'];
            $bankaccount->account_number = $data['account_number'];
            $bankaccount->save();


            return $bankaccount;
        } catch (\Throwable $th) {
            Log::error('BankAccount creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(BankAccount $bankaccount, array $data): BankAccount
    {
        try {
            $data['bank'] = $data['bank_id'];
            $bankaccount->update($data);
            $bankaccount = BankAccount::find($bankaccount->id);

            return $bankaccount;
        } catch (\Throwable $th) {
            Log::error('BankAccount update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(BankAccount $bankaccount): bool
    {
        try {
            return $bankaccount->delete();
        } catch (\Throwable $th) {
            Log::error('BankAccount deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}
