<?php

namespace App\Services\Api\V1;

use App\Models\CashierHasUser;
use App\Models\CashRegister;


use App\Services\FilterService\QueryFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class CashRegisterService
{
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = CashRegister::query();
            $cashRegisterService = new QueryFilter();
            $banks = $cashRegisterService->apply($query, $filters)->get();

            return $banks;
        } catch (\Throwable $th) {
            Log::error('banks filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): CashRegister
    {

        try {
            $cashRegister = new CashRegister();
            $cashRegister->user_id = Auth::user()->id;
            $cashRegister->branch_id = $data['branch_id'];
            $cashRegister->cashier_id = $data['cashier_id'];
            $cashRegister->cash_in_hand = $data['cash_in_hand'];
            $cashRegister->cheque_in_hand = $data['cheque_in_hand'];
            $cashRegister->date = $data['date'];
            $cashRegister->save();

            $user = CashierHasUser::where('cashier_id', $data['cashier_id'])
                        ->where('user_id', auth()->user()->id)
                        ->latest('id')
                        ->first();
                    $user->status = 'active';
                    $user->update();

            return $cashRegister;
        } catch (\Throwable $th) {
            Log::error('CashRegister creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(CashRegister $cashRegister, array $data): CashRegister
    {
        try {

            $cashRegister->update($data);
            $cashRegister = CashRegister::find($cashRegister->id);

            return $cashRegister;
        } catch (\Throwable $th) {
            Log::error('CashRegister update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(CashRegister $cashRegister): bool
    {
        try {
            return $cashRegister->delete();
        } catch (\Throwable $th) {
            Log::error('CashRegister deletion failed', ['error' => $th]);
            throw $th;
        }
    }
}
