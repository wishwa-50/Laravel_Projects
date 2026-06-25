<?php

namespace App\Services\Api\V1;

use App\Models\BankAccount;
use App\Models\CashInBank;


use App\Models\CashRegister;
use App\Models\FinanceGlTransaction;
use App\Services\FilterService\QueryFilter;
use App\Traits\FinanceGlTransactionTrait;
use App\Traits\GetCollectionSummary;
use Auth;
use Carbon\Carbon;
use DB;
use Http;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class CashInBankService
{
    use FinanceGlTransactionTrait;
    use GetCollectionSummary;
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = CashInBank::query();
            $cashInBankService = new QueryFilter();
            $banks = $cashInBankService->apply($query, $filters)->get();

            return $banks;
        } catch (\Throwable $th) {
            Log::error('banks filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data)
    {
        $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
        $input = $data;
        $input['banked_time'] = now();
        $input['cashier_id'] = auth()->user()->id;
        $input['branch_id'] = auth()->user()->branch_id;
        $input['ref_no'] = $ref_no;

        $cash_register = CashRegister::where('user_id', auth()->user()->id)->where('status', '1')->latest('id')->first();
        if (!$cash_register) {
            return 1;
        }

        $startDate = Carbon::parse($input['date'])->startOfDay();
        $endDate = Carbon::parse($input['date'])->endOfDay();

        $total_cash_in_hand = $this->total_cash_in_hand($startDate,$endDate , $cash_register->id,$cash_register->cashier_id, auth()->user()->id);
        // dd($total_cash_in_hand);

        if($input['cash_banked'] > $total_cash_in_hand){
            return 4;
        }


        $cashInBank = new CashInBank();

        $cashInBank->branch_id = $input['branch_id'];
        $cashInBank->cashier_id = $input['cashier_id'];
        $cashInBank->bank_id = $input['bank_id'];
        $cashInBank->bank_account_id = $input['bank_account_id'];
        $cashInBank->cash_in_hand = $input['cash_in_hand'];
        $cashInBank->cash_banked = $input['cash_banked'];
        $cashInBank->banked_time = $input['banked_time'];
        $cashInBank->ref_no = $input['ref_no'];
        $cashInBank->cash_register_id = $cash_register->id;
        $cashInBank->save();

        //gl transaction
        $cashier = $cash_register->cashier;
        $dr_gl_id = $cashier->gl_id;
        $bankAccount = BankAccount::findOrFail($input['bank_account_id']);
        $cr_gl_id = $bankAccount->gl_id;

        $glArray = [
            [
                'gl_account_id' => $cr_gl_id,
                'branch_id' => $bankAccount->branch_id,
                'transaction_type' => 'DR',
                'amount' => $input['cash_banked'],
            ],
            [
                'gl_account_id' => $dr_gl_id,
                'branch_id' => Auth::user()->branch_id,
                'transaction_type' => 'CR',
                'amount' => $input['cash_banked'],
            ],
        ];

        // dd($glArray);

        foreach ($glArray as $gl) {
            $gl_transaction = $this->storeGlTransaction(
                $gl['gl_account_id'],
                $gl['branch_id'],
                $ref_no,
                "Cash Bank - " . $cashier->name,
                $gl['transaction_type'],
                'CBN',
                $gl['amount'],
                ''
            );

            if (!$gl_transaction['success']) {
                return 2;
            }
        }
        /* Inter Bank Transaction */
        $from_branch = $bankAccount->branch_id;
        $to_branch = auth()->user()->branch_id;
        $description = "Cash Bank - " . $cashier->name;
        if ($from_branch != $to_branch) {
            $from_branch_transaction_type = 'CR';
            $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'CBNIT', $input['cash_banked']);

            if (!$interBranchGlTransaction['success']) {
                return 3;
            }
        }
        /* ********************** */
        $gl_transaction = $this->approveOrRejectGlTransaction($ref_no, 1);

        if (!$gl_transaction['success']) {
            return 2;
        }

        return $cashInBank;


    }
}
