<?php

namespace App\Services\Api\V1;

use App\Models\BankAccount;
use App\Models\ChequeBank;
use App\Models\CashRegister;
use App\Models\FinanceGlTransaction;
use App\Models\PaymentCollectionCheque;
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


class ChequeBankService
{
    use FinanceGlTransactionTrait;
    use GetCollectionSummary;
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = ChequeBank::query();
            $chequeBankService = new QueryFilter();
            $banks = $chequeBankService->apply($query, $filters)->get();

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
        $totalAmount = PaymentCollectionCheque::whereIn('id', $input['cheques'])->sum('amount');

        $cash_register = CashRegister::where('user_id', auth()->user()->id)->where('status', '1')->latest('id')->first();
        if (!$cash_register) {
            return 1;
        }
        $cheque_in_hand = (new PaymentCollectionCheque())->getTodayChequeTotal($cash_register->id);


        if($totalAmount > $cheque_in_hand){
            return 4;
        }


        $chequeBank = new ChequeBank();

        $chequeBank->branch_id = auth()->user()->branch_id;
        $chequeBank->cashier_id = auth()->user()->id;
        $chequeBank->bank_id = $input['bank_id'];
        $chequeBank->bank_account_id = $input['bank_account_id'];
        $chequeBank->cheque_in_hand = $cheque_in_hand;
        $chequeBank->cheque_bank = $totalAmount;
        $chequeBank->banked_time = Carbon::now();
        $chequeBank->ref_no = $ref_no;
        $chequeBank->cash_register_id = $cash_register->id;
        $chequeBank->save();

        foreach ($data['cheques'] as $chequeId) {
                $cheque = PaymentCollectionCheque::find($chequeId);
                $cheque->update([
                    'is_banked' => 1
                ]);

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
                'amount' => $totalAmount,
            ],
            [
                'gl_account_id' => $dr_gl_id,
                'branch_id' => Auth::user()->branch_id,
                'transaction_type' => 'CR',
                'amount' => $totalAmount,
            ],
        ];

        // dd($glArray);

        foreach ($glArray as $gl) {
            $gl_transaction = $this->storeGlTransaction(
                $gl['gl_account_id'],
                $gl['branch_id'],
                $ref_no,
                "Cheque Bank",
                $gl['transaction_type'],
                'CHB',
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
        $description = "Cheque Bank";
        if ($from_branch != $to_branch) {
            $from_branch_transaction_type = 'CR';
            $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'CHBIT', $totalAmount);

            if (!$interBranchGlTransaction['success']) {
                return 3;
            }
        }
        /* ********************** */
        $gl_transaction = $this->approveOrRejectGlTransaction($ref_no, 1);

        if (!$gl_transaction['success']) {
            return 2;
        }

        return $chequeBank;


    }
}
}
