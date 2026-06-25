<?php

namespace App\Services\Api\V1;

use App\Models\CashRegister;
use App\Models\PaymentCollectionCheque;
use App\Models\ProposalChargeHistory;
use App\Models\ProposalHasCharges;


use App\Services\FilterService\QueryFilter;
use App\Traits\FinanceGlTransactionTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class ProposalHasChargesService
{
    use FinanceGlTransactionTrait;
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = ProposalHasCharges::query();
            $proposalHasChargesService = new QueryFilter();
            $charges = $proposalHasChargesService->apply($query, $filters)->get();

            return $charges;
        } catch (\Throwable $th) {
            Log::error('charges filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function get_payments_filter(array $filter): Collection
    {
        try {
            $filters = [
                // ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
                ['field' => 'proposal_charge.proposal.policy.policy_code', 'operator' => 'like', 'type' => 'or', 'value' => $filter['policy_code'] ?? null],

            ];

            $query = ProposalChargeHistory::query();
            $proposalChargeHistoryService = new QueryFilter();
            $payments = $proposalChargeHistoryService->apply($query, $filters)->get();

            return $payments;
        } catch (\Throwable $th) {
            Log::error('charges filter failed', ['error' => $th]);
            throw $th;
        }
    }


    public function pay_charge(ProposalHasCharges $charge, array $data)
    {
        $amount = $data['charge_amount'];
        $remark = $data['remark'];
        $payment_method = $data['payment_method'];
        $remaining_balance = $charge->total_amount - $charge->settled_amount;
        $cash_register = CashRegister::where('user_id', auth()->user()->id)->where('status', '1')->latest('id')->first();

        $date = $charge->next_due_date ?? today();
        $date = Carbon::parse($date);

        if ($charge->status === 'paid') {
            return 1;
        }
        if ($amount > $charge->total_amount) {
            return 2;
        }
        if (!$cash_register) {
            return 3;
        }

        if ($charge->payment_type === 'installment_plan') {


            $charge->increment('settled_amount', $amount);
            $charge->increment('installment_number');
            $charge->next_due_date = $date->addDays(30);

            if ($remaining_balance <= $amount) {
                $charge->status = 'paid';

            } else {
                $charge->status = 'partial';
            }
            $charge->save();

            $charge_history = new ProposalChargeHistory();
            $charge_history->charge_id = $charge->id;
            $charge_history->amount_paid = $amount;
            $charge_history->payment_date = today();
            $charge_history->payment_method = $payment_method;

            if ($payment_method == 'cheque') {
                $charge_history->bank_id = $data['bank_id'];
                $charge_history->cheque_number = $data['cheque_number'];
                $charge_history->cheque_date = $data['cheque_date'];
            }

            $charge_history->installment_number = $charge->installment_number;
            $charge_history->status = 'paid';
            $charge_history->remarks = $remark;
            $charge_history->cash_register_id = $cash_register->id;
            $charge_history->user_id = auth()->user()->id;
            $charge_history->save();

            //save if pay by cheque
            if ($payment_method == 'cheque') {
                $paymentCollectionCheque = new PaymentCollectionCheque();
                $paymentCollectionCheque->payment_id = $charge_history->id;
                $paymentCollectionCheque->bank_id = $data['bank_id'];
                $paymentCollectionCheque->cheque_number = $data['cheque_number'];
                $paymentCollectionCheque->cheque_date = $data['cheque_date'];
                $paymentCollectionCheque->amount = $amount;
                $paymentCollectionCheque->cash_register_id = $cash_register->id;
                $paymentCollectionCheque->status = '1';
                $paymentCollectionCheque->save();
            }

            // $this->storeGlTransaction(
            //             $gl['gl_account_id'],
            //             null,
            //             $customer_receipt->ref_no,
            //             $customer_receipt->description,
            //             $gl['transaction_type'],
            //             'CUR',
            //             $gl['amount'],
            //             ''
            //         );

            return 200;
        }
        if ($charge->payment_type === 'full_payment') {
            $charge->increment('settled_amount', $amount);

            // if ($remaining_balance <= $amount) {
            //     $charge->status = 'paid';
            // } else {
            //     $charge->status = 'partial';
            // }

            if ($remaining_balance != $amount) {
                return 4;
            }
            $charge->status = 'paid';
            $charge->save();

            $charge_history = new ProposalChargeHistory();
            $charge_history->charge_id = $charge->id;
            $charge_history->amount_paid = $amount;
            $charge_history->payment_date = today();
            $charge_history->payment_method = $payment_method;

            if ($payment_method == 'cheque') {
                $charge_history->bank_id = $data['bank_id'];
                $charge_history->cheque_number = $data['cheque_number'];
                $charge_history->cheque_date = $data['cheque_date'];
            }

            $charge_history->status = 'paid';
            $charge_history->remarks = $remark;
            $charge_history->cash_register_id = $cash_register->id;
            $charge_history->user_id = auth()->user()->id;
            $charge_history->save();

            //save if pay by cheque
            if ($payment_method == 'cheque') {
                $paymentCollectionCheque = new PaymentCollectionCheque();
                $paymentCollectionCheque->payment_id = $charge_history->id;
                $paymentCollectionCheque->bank_id = $data['bank_id'];
                $paymentCollectionCheque->cheque_number = $data['cheque_number'];
                $paymentCollectionCheque->cheque_date = $data['cheque_date'];
                $paymentCollectionCheque->amount = $amount;
                $paymentCollectionCheque->cash_register_id = $cash_register->id;
                $paymentCollectionCheque->status = '1';
                $paymentCollectionCheque->save();
            }

            // $this->storeGlTransaction(
            //             $gl['gl_account_id'],
            //             null,
            //             $customer_receipt->ref_no,
            //             $customer_receipt->description,
            //             $gl['transaction_type'],
            //             'CUR',
            //             $gl['amount'],
            //             ''
            //         );

            return 200;
        }


    }

}
