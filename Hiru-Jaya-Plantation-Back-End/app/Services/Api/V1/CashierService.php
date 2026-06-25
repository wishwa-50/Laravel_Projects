<?php

namespace App\Services\Api\V1;

use App\Models\BankAccount;
use App\Models\Branch;
use App\Models\Cashier;
use App\Models\CashierHasUser;
use App\Models\CashierTransaction;
use App\Models\CashRegister;
use App\Models\FinanceGlTransaction;
use App\Services\FilterService\QueryFilter;
use App\Traits\FinanceGlTransactionTrait;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class CashierService
{
    use FinanceGlTransactionTrait;
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = Cashier::query();
            $cashierService = new QueryFilter();
            $cashiers = $cashierService->apply($query, $filters)->get();

            return $cashiers;
        } catch (\Throwable $th) {
            Log::error('cashiers filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data): Cashier
    {

        try {
            $cashier = new Cashier();
            $cashier->name = $data['name'];
            $cashier->code = $this->cashier_code($data['branch_id']);
            $cashier->branch_id = $data['branch_id'];
            $cashier->gl_id = $data['gl_id'];
            $cashier->created_by = Auth::user()->id;
            $cashier->save();
            if ($cashier) {
                foreach ($data['user_ids'] as $user_id) {
                    CashierHasUser::create([
                        'branch_id' => $data['branch_id'],
                        'cashier_id' => $cashier->id,
                        'user_id' => $user_id,
                    ]);
                }
            }
            return $cashier;
        } catch (\Throwable $th) {
            Log::error('Cashier creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(Cashier $cashier, array $data): Cashier
    {
        try {

            $cashier->update($data);
            $cashier = Cashier::find($cashier->id);

            return $cashier;
        } catch (\Throwable $th) {
            Log::error('Cashier update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(Cashier $cashier): bool
    {
        try {
            return $cashier->delete();
        } catch (\Throwable $th) {
            Log::error('Cashier deletion failed', ['error' => $th]);
            throw $th;
        }
    }

    public function cashier_code($branche_id)
    {
        try {
            $branch = Branch::find($branche_id);
            $cashier = Cashier::withTrashed()
                ->where('branch_id', $branche_id)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if ($cashier) {
                $lastReceiptId = (int) str_replace('CH/' . $branch->code . '/', '', $cashier->code);
                $newId = str_pad($lastReceiptId + 1, 4, '0', STR_PAD_LEFT);
            } else {
                $newId = '0001';
            }

            $code = 'CH/' . $branch->code . '/' . $newId;

            // Before inserting, ensure uniqueness
            while (Cashier::where('code', $code)->exists()) {
                $newId = str_pad((int) $newId + 1, 4, '0', STR_PAD_LEFT);
                $code = 'CH/' . $branch->code . '/' . $newId;
            }
            return $code;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function top_up_cashier($request)
    {
        $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
        $cash_register = CashRegister::where('status', '1')
            ->where('user_id', $request->user_id)
            ->where('cashier_id', $request->cashier_id)
            ->latest('id')
            ->first();
        $input = $request->all();
        $input['type'] = 'credit';
        $input['description'] = 'top-up';
        $input['cash_register_id'] = $cash_register->id;
        $input['ref_no'] = $ref_no;
        CashierTransaction::Create($input);

        /** Gl Transaction */
        $cashier = Cashier::find($request->cashier_id);
        $dr_gl_id = $cashier->gl_id;
        $bankAccount = BankAccount::find($request->account_id);
        $cr_gl_id = $bankAccount->gl_id;
        $glArray = [
            [
                'gl_account_id' => $dr_gl_id,
                'branch_id' => Auth::user()->branch_id,
                'transaction_type' => 'DR',
                'amount' => $request->amount,
            ],
            [
                'gl_account_id' => $cr_gl_id,
                'branch_id' => $bankAccount->branch_id,
                'transaction_type' => 'CR',
                'amount' => $request->amount,
            ],
        ];

        foreach ($glArray as $gl) {
            $gl_transaction = $this->storeGlTransaction(
                $gl['gl_account_id'],
                $gl['branch_id'],
                $ref_no,
                "Cashier Top Up - " . $cashier->name,
                $gl['transaction_type'],
                'CTU',
                $gl['amount'],
                ''
            );

            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }

        }
        /* Inter Bank Transaction */
        $from_branch = $bankAccount->branch_id;
        $to_branch = auth()->user()->branch_id;
        $description = "Cashier Top Up - " . $cashier->name;
        if ($from_branch != $to_branch) {
            $from_branch_transaction_type = 'DR';
            $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'CTUIT', $gl['amount']);

            if (!$interBranchGlTransaction['success']) {
                return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
            }
        }
        /* ********************** */
        $gl_transaction = $this->approveOrRejectGlTransaction($ref_no, 1);
        if (!$gl_transaction['success']) {
            return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
        }
        /** End Gl Transaction */
    }
}
