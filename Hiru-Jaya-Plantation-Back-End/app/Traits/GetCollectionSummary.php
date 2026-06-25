<?php

namespace App\Traits;

use App\Models\CashierTransaction;
use App\Models\CashInBank;
use App\Models\CashRegister;
use App\Models\ChequeBank;
use App\Models\ProposalChargeHistory;
use DB;
use Illuminate\View\Engines\Engine;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Response;
use Throwable;

trait GetCollectionSummary
{

    public function get_collection_summary($startDate, $endDate, $cash_register_id, $user_id)
    {
        try {
            $installment_payments = ProposalChargeHistory::whereBetween('created_at', [$startDate, $endDate])
                ->whereHas('proposal_charge', function ($q) {
                    $q->where('payment_type', 'installment_plan');
                })
                ->where('user_id', $user_id)
                ->where('cash_register_id', $cash_register_id)
                ->select('payment_method', DB::raw('SUM(amount_paid) as total_paid'))
                ->groupBy('payment_method')
                ->pluck('total_paid', 'payment_method');

            $full_payments = ProposalChargeHistory::whereBetween('created_at', [$startDate, $endDate])
                ->whereHas('proposal_charge', function ($q) {
                    $q->where('payment_type', 'full_payment');
                })
                ->where('user_id', $user_id)
                ->where('cash_register_id', $cash_register_id)
                ->select('payment_method', DB::raw('SUM(amount_paid) as total_paid'))
                ->groupBy('payment_method')
                ->pluck('total_paid', 'payment_method');

            // meken mehema Enne
            // [
            //   "cash" => 15000,
            //   "cheque" => 25000,
            //   "transfer" => 10000,
            // ]
            $installment_payments = array_merge([
                'cash' => 0,
                'cheque' => 0,
                'transfer' => 0,
            ], $installment_payments->toArray());

            $full_payments = array_merge([
                'cash' => 0,
                'cheque' => 0,
                'transfer' => 0,
            ], $full_payments->toArray());

            $data = [
                'installment_payments' => $installment_payments,
                'full_payments' => $full_payments,
            ];
            return $data;
            // dd($data);

        } catch (Throwable $th) {
            dd($th);
            Log::error('Get collection summary failed', ['error' => $th]);
            return responseError(__('Get collection summary failed'), Response::HTTP_INTERNAL_SERVER_ERROR);
        }

    }

    public function cash_bank($startDate, $endDate, $cash_register_id, $user_id)
    {
        try {
            $cash_bank = CashInBank::whereBetween('banked_time', [$startDate, $endDate])
                ->where('cashier_id', $user_id)
                ->where('cash_register_id', $cash_register_id)
                ->sum('cash_banked');
            return $cash_bank;
        } catch (\Throwable $th) {
            dd($th);
            return $th->getMessage();
        }
    }

    public function opening_balance($type, $user_id)
    {
        try {
            $balance = CashRegister::where('user_id', $user_id)
                ->where('status', '1')
                ->latest('id')
                ->first();
            if ($type == 'cash') {
                return $balance->cash_in_hand ?? 0;
            } elseif ($type == 'cheque') {
                return $balance->cheque_in_hand ?? 0;
            }
        } catch (\Throwable $th) {
            dd($th);
            return $th->getMessage();
        }
    }

    public function total_cheques_banked($startDate, $endDate, $cash_register_id, $user_id)
    {
        try {
            $cheque_bank = ChequeBank::whereBetween('banked_time', [$startDate, $endDate])
                ->where('cashier_id', $user_id)
                ->where('cash_register_id', $cash_register_id)
                ->sum('cheque_bank');
            return $cheque_bank;
        } catch (\Throwable $th) {
            dd($th);
            return $th->getMessage();
        }
    }

    public function total_cashier_topup($startDate, $endDate, $cashier_id, $cash_register_id, $user_id)
    {
        try {
            $topup = CashierTransaction::whereBetween('created_at', [$startDate, $endDate])
                ->where('user_id', $user_id)
                ->where('cashier_id', $cashier_id)
                ->where('cash_register_id', $cash_register_id)
                ->where('type', 'credit')
                ->where('description', 'top-up')
                ->sum('amount');
            return $topup ?? 0;
        } catch (\Throwable $th) {
            dd($th);
            return $th->getMessage();
        }
    }

    public function total_cash_in_hand($startDate, $endDate, $cash_register_id,$cashier_id, $user_id)
    {
        try {
            $collection_data = $this->get_collection_summary($startDate, $endDate, $cash_register_id, $user_id);
            $total_cash_collection = $collection_data['installment_payments']['cash'] + $collection_data['full_payments']['cash'];
            $total_cashier_top_up = $this->total_cashier_topup($startDate, $endDate, $cashier_id, $cash_register_id, $user_id);
            $total_cash_banked = $this->cash_bank($startDate, $endDate, $cash_register_id, $user_id);
            $total_cash_in_hand = $total_cash_collection - $total_cash_banked;
            $opening_cash_balance = $this->opening_balance('cash', $user_id);

            // dd($total_cash_banked);

            $total_cash_in_hand = $total_cashier_top_up + $total_cash_in_hand + $opening_cash_balance;
            // dd($total_cash_in_hand);
            return $total_cash_in_hand;

        } catch (\Throwable $th) {
            dd($th);
            return $th->getMessage();
        }
    }
}
