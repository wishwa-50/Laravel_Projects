<?php

namespace Modules\Admin\app\Traits;

use Throwable;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\CashierTransaction;
use Modules\Admin\app\Models\CashInBank;
use Modules\Admin\app\Models\CashRegister;
use Modules\Admin\app\Models\ChequeBank;
use Modules\Admin\app\Models\FacilityCashOut;
use Modules\BusinessLoan\app\Models\BusinessLoanChargesCancel;
use Modules\BusinessLoan\app\Models\BusinessLoanFacilityCharge;
use Modules\BusinessLoan\app\Models\BusinessLoanPayment;
use Modules\BusinessLoan\app\Models\BusinessLoanPaymentCancel;
use Modules\Customer\app\Models\Customer;
use Modules\GroupLoan\app\Models\GroupLoanCharges;
use Modules\GroupLoan\app\Models\GroupLoanChargesCancel;
use Modules\GroupLoan\app\Models\GroupLoanPayment;
use Modules\GroupLoan\app\Models\GroupLoanPaymtCancel;
use Modules\GroupLoan\app\Models\SavingAccountTransaction;
use Modules\Leasings\app\Models\LeasingFacilityCharge;
use Modules\Leasings\app\Models\LeasingPayment;
use Modules\Pawning\app\Models\PawningLoan;
use Modules\Pawning\app\Models\PawningLoanCharges;
use Modules\Pawning\app\Models\PawningPayment;
use Modules\Pawning\app\Models\ProductHasCharge;
use Modules\PersonalLoan\app\Models\PersonalLoanFacilityCharge;
use Modules\PersonalLoan\app\Models\PersonalLoanPayment;

trait GetCollectionSummary
{
    public function get_collection_summary($startDate, $endDate, $cash_register_id, $user_id)
    {
        try {
            $micro_payments = GroupLoanPayment::with('facility.customer')
                ->whereBetween('created_at', [$startDate, $endDate])
                // ->where('status', 'confirm')
                ->where('created_by', $user_id)
                ->where('cash_register_id', $cash_register_id)
                // ->whereHas('facility.customer', function ($query) {
                //     $query->where('branch_id', auth()->user()->branch_id);
                // })
                ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                ->select('payment_type', DB::raw('SUM(paid_amount) as total_paid'))
                ->groupBy('payment_type')
                ->pluck('total_paid', 'payment_type');

            $bl_payments = BusinessLoanPayment::with('facility.customer')
                ->whereBetween('created_at', [$startDate, $endDate])
                // ->where('status', 'confirm')
                ->where('created_by', $user_id)
                ->where('cash_register_id', $cash_register_id)
                // ->whereHas('facility.customer', function ($query) {
                //     $query->where('branch_id', auth()->user()->branch_id);
                // })
                ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                ->select('payment_type', DB::raw('SUM(paid_amount) as total_paid'))
                ->groupBy('payment_type')
                ->pluck('total_paid', 'payment_type');

            $hp_payments = LeasingPayment::with('facility.customer')
                ->whereBetween('created_at', [$startDate, $endDate])
                // ->where('status', 'confirm')
                ->where('created_by', $user_id)
                // ->whereHas('facility.customer', function ($query) {
                //     $query->where('branch_id', auth()->user()->branch_id);
                // })
                ->where('cash_register_id', $cash_register_id)
                ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                ->select('payment_type', DB::raw('SUM(paid_amount) as total_paid'))
                ->groupBy('payment_type')
                ->pluck('total_paid', 'payment_type');
            // $pl_payments = PersonalLoanPayment::with('facility.customer')
            //     ->whereBetween('created_at', [$startDate, $endDate])
            //     ->where('status', 'confirm')
            //     ->where('created_by', $user_id)
            //     // ->whereHas('facility.customer', function ($query) {
            //     //     $query->where('branch_id', auth()->user()->branch_id);
            //     // })
            //     ->where('cash_register_id', $cash_register_id)
            //     ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
            //     ->select('payment_type', DB::raw('SUM(paid_amount) as total_paid'))
            //     ->groupBy('payment_type')
            //     ->pluck('total_paid', 'payment_type');

            $micro_payments = array_merge([
                'cash' => 0,
                'cheque' => 0,
                'transfer' => 0,
            ], $micro_payments->toArray());

            $bl_payments = array_merge([
                'cash' => 0,
                'cheque' => 0,
                'transfer' => 0,
            ], $bl_payments->toArray());

            $hp_payments = array_merge([
                'cash' => 0,
                'cheque' => 0,
                'transfer' => 0,
            ], $hp_payments->toArray());

            $pl_payments = array_merge([
                'cash' => 0,
                'cheque' => 0,
                'transfer' => 0,
            ]);

            return [
                'micro_payments' => $micro_payments,
                'bl_payments' => $bl_payments,
                'hp_payments' => $hp_payments,
                'pl_payments' => $pl_payments,
            ];
        } catch (Throwable $th) {
            return $th->getMessage();
        }
    }
    public function get_charges($startDate, $endDate, $cash_register_id, $user_id)
    {
        try {
            $micro_charges = GroupLoanCharges::with('facility.customer')->select('charges_type', DB::raw('SUM(payment_amount) as total_amount'))
                ->whereBetween('created_at', [$startDate, $endDate])
                ->where('created_by', $user_id)
                // ->whereHas('facility.customer', function ($query) {
                //     $query->where('branch_id', auth()->user()->branch_id);
                // })
                ->where('cash_register_id', $cash_register_id)
                ->whereIn('status', ['paid', 'cancled'])
                ->groupBy('charges_type')
                ->get()
                ->toArray();

            $bl_cahrges = BusinessLoanFacilityCharge::with('facility.customer')->select('charges_type', DB::raw('SUM(payment_amount) as total_amount'))
                ->whereBetween('created_at', [$startDate, $endDate])
                ->where('created_by', $user_id)
                // ->whereHas('facility.customer', function ($query) {
                //     $query->where('branch_id', auth()->user()->branch_id);
                // })
                ->where('cash_register_id', $cash_register_id)
                ->whereIn('status', ['paid', 'cancled'])
                ->groupBy('charges_type')
                ->get()
                ->toArray();

            $pawning_charges = PawningLoanCharges::where('cash_register_id', $cash_register_id)
                 ->select('charges_type', DB::raw('SUM(amount) as total_amount'))
                ->groupBy('charges_type')
                 ->get()
                ->toArray();

            // $pl_cahrges = PersonalLoanFacilityCharge::with('facility.customer')->select('charges_type', DB::raw('SUM(payment_amount) as total_amount'))
            //     ->whereBetween('created_at', [$startDate, $endDate])
            //     ->where('created_by', $user_id)
            //     // ->whereHas('facility.customer', function ($query) {
            //     //     $query->where('branch_id', auth()->user()->branch_id);
            //     // })
            //     ->where('cash_register_id', $cash_register_id)
            //     ->where('status', 'paid')
            //     ->groupBy('charges_type')
            //     ->get()
            //     ->toArray();
            $hp_cahrges = LeasingFacilityCharge::with('facility.customer')->select('charges_type', DB::raw('SUM(payment_amount) as total_amount'))
                ->whereBetween('created_at', [$startDate, $endDate])
                ->where('created_by', $user_id)
                // ->whereHas('facility.customer', function ($query) {
                //     $query->where('branch_id', auth()->user()->branch_id);
                // })
                ->where('cash_register_id', $cash_register_id)
                ->groupBy('charges_type')
                ->get()
                ->toArray();

            // $pawning_charges = ProductHasCharge::join('pawning_loans', 'product_has_charges.product_id', '=', 'pawning_loans.product_id')
            //     ->select('product_has_charges.charges_type', DB::raw('SUM(product_has_charges.amount) as total_amount'))
            //     ->where('pawning_loans.cash_issue_user_id', $user_id)
            //     // ->where('pawning_loans.branch_id', auth()->user()->branch_id)
            //     ->where('pawning_loans.cash_register_id', $cash_register_id)
            //     ->whereBetween('pawning_loans.cash_issue_date', [$startDate, $endDate])
            //     ->groupBy('product_has_charges.charges_type')
            //     ->get()
            //     ->toArray();

            return [
                'micro_charges' => $micro_charges,
                'bl_cahrges' =>  $bl_cahrges,
                'pl_cahrges' => [],
                'hp_cahrges' => $hp_cahrges,
                'pawning_charges' => $pawning_charges
            ];
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function get_meber_fees($startDate, $endDate, $user_id)
    {
        try {
            $member_fees = Customer::where('status', 'active')->where('meber_fee_user', $user_id)->whereBetween('joining_date', [$startDate, $endDate])->sum('joining_fee');
            return $member_fees;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function pawning_payments($startDate, $endDate, $cash_register_id)
    {
        try {
            $pawning_payments = PawningPayment::with('loan')->whereBetween('created_at', [$startDate, $endDate])
                ->where('payment_status', '1')
                // ->where('created_user_id', $user_id)
                ->where('cash_register_id', $cash_register_id)
                // ->whereHas('loan', function ($query) {
                //     $query->where('branch_id', auth()->user()->branch_id);
                // })
                ->sum('payment_amount');
            return $pawning_payments ??0;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function pawning_cash_Issued($startDate, $endDate, $cash_register_id, $user_id)
    {

        try {
            // $pawning_cash_issued = PawningLoan::with('loan')->whereBetween('cash_issue_date', [$startDate, $endDate])
            //     ->whereNotIn('loan_status', ['0', '2', '5', '6'])
            //     ->where('is_cash_issue', '1')
            //     ->where('cash_issue_user_id', $user_id)$pawning_charges
            //     // ->where('branch_id', auth()->user()->branch_id)
            //     ->where('cash_register_id', $cash_register_id)
            //     ->sum('loan_amount');
            return 0;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function get_charges_collection($startDate, $endDate, $cash_register_id, $user_id)
    {
        try {
            $micro_charges = GroupLoanCharges::with('facility.customer')->select('charges_type', DB::raw('SUM(payment_amount) as total_amount'))
                ->whereBetween('created_at', [$startDate, $endDate])
                ->where('created_by', $user_id)
                // ->whereHas('facility.customer', function ($query) {
                //     $query->where('branch_id', auth()->user()->branch_id);
                // })
                ->where('cash_register_id', $cash_register_id)
                // ->whereIn('status', ['paid','pending-cancel'])
                ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                ->select('payment_type', DB::raw('SUM(payment_amount) as total_paid'))
                ->groupBy('payment_type')
                ->pluck('total_paid', 'payment_type');

            $bl_cahrges = BusinessLoanFacilityCharge::with('facility.customer')->select('charges_type', DB::raw('SUM(payment_amount) as total_amount'))
                ->whereBetween('created_at', [$startDate, $endDate])
                ->where('created_by', $user_id)
                // ->whereHas('facility.customer', function ($query) {
                //     $query->where('branch_id', auth()->user()->branch_id);
                // })
                ->where('cash_register_id', $cash_register_id)
                // ->where('status', 'paid')
                ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                ->select('payment_type', DB::raw('SUM(payment_amount) as total_paid'))
                ->groupBy('payment_type')
                ->pluck('total_paid', 'payment_type');

            // $pl_cahrges = PersonalLoanFacilityCharge::with('facility.customer')->select('charges_type', DB::raw('SUM(payment_amount) as total_amount'))
            //     ->whereBetween('created_at', [$startDate, $endDate])
            //     ->where('created_by', $user_id)
            //     // ->whereHas('facility.customer', function ($query) {
            //     //     $query->where('branch_id', auth()->user()->branch_id);
            //     // })
            //     ->where('cash_register_id', $cash_register_id)
            //     ->where('status', 'paid')
            //     ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
            //     ->select('payment_type', DB::raw('SUM(payment_amount) as total_paid'))
            //     ->groupBy('payment_type')
            //     ->pluck('total_paid', 'payment_type');

            $hp_cahrges = LeasingFacilityCharge::with('facility.customer')->select('charges_type', DB::raw('SUM(payment_amount) as total_amount'))
                ->whereBetween('created_at', [$startDate, $endDate])
                ->where('created_by', $user_id)
                // ->whereHas('facility.customer', function ($query) {
                //     $query->where('branch_id', auth()->user()->branch_id);
                // })
                ->where('cash_register_id', $cash_register_id)
                ->where('status', 'paid')
                ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                ->select('payment_type', DB::raw('SUM(payment_amount) as total_paid'))
                ->groupBy('payment_type')
                ->pluck('total_paid', 'payment_type');

            // $pawning_charges = ProductHasCharge::join('pawning_loans', 'product_has_charges.product_id', '=', 'pawning_loans.product_id')
            //     ->select('product_has_charges.charges_type', DB::raw('SUM(product_has_charges.amount) as total_amount'))
            //     ->where('pawning_loans.cash_issue_user_id', $user_id)
            //     // ->where('pawning_loans.branch_id', auth()->user()->branch_id)
            //     ->where('pawning_loans.cash_register_id', $cash_register_id)
            //     ->whereBetween('pawning_loans.cash_issue_date', [$startDate, $endDate])
            //     ->groupBy('product_has_charges.charges_type')
            //     ->get()
            //     ->toArray();

            $pawning_charges = PawningLoanCharges::where('cash_register_id', $cash_register_id)
                ->selectRaw('payment_type, SUM(amount) as total')
                ->groupBy('payment_type')
                ->pluck('total', 'payment_type')
                ->toArray();

            $pawning_charges = array_merge([
                'cash' => 0,
                'cheque' => 0,
                'transfer' => 0,
            ], $pawning_charges);


            $micro_charges = array_merge([
                'cash' => 0,
                'cheque' => 0,
                'transfer' => 0,
            ], $micro_charges->toArray());
            $bl_cahrges = array_merge([
                'cash' => 0,
                'cheque' => 0,
                'transfer' => 0,
            ], $bl_cahrges->toArray());
            $pl_cahrges = array_merge([
                'cash' => 0,
                'cheque' => 0,
                'transfer' => 0,
            ]);
            $hp_cahrges = array_merge([
                'cash' => 0,
                'cheque' => 0,
                'transfer' => 0,
            ]);

            return [
                'micro_charges' => $micro_charges,
                'bl_cahrges' => $bl_cahrges,
                'pl_cahrges' => $pl_cahrges,
                'hp_cahrges' => $hp_cahrges,
                'pawning_charges' => $pawning_charges
            ];
        } catch (\Throwable $th) {
            return $th->getMessage();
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
            return  $cheque_bank;
        } catch (\Throwable $th) {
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
            return intval($topup) ?? 0;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function total_cashier_saving_deposit($startDate, $endDate, $cash_register_id, $user_id)
    {
        try {
            $deposit = SavingAccountTransaction::whereBetween('created_at', [$startDate, $endDate])
                ->where('cash_register_id', $cash_register_id)
                ->where('type', 'CR')
                ->sum('credit');
            return $deposit ?? 0;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function total_cashier_saving_withdraw($startDate, $endDate, $cash_register_id, $user_id)
    {
        try {
            $withdraw = SavingAccountTransaction::whereBetween('created_at', [$startDate, $endDate])
                ->where('cash_register_id', $cash_register_id)
                ->where('type', 'DR')
                ->sum('debit');
            return $withdraw ?? 0;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function facility_cash_out($startDate, $endDate, $cash_register_id, $user_id)
    {
        try {
            $facility_cash_out = FacilityCashOut::whereBetween('created_at', [$startDate, $endDate])
                ->where('cash_register_id', $cash_register_id)
                ->where('status', 'approved')
                ->sum('amount');
            return $facility_cash_out ?? 0;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function cancelled_payments($startDate, $endDate, $cash_register_id, $user_id)
    {
        try {
            $total_group_loan = GroupLoanPaymtCancel::whereBetween('cancel_date', [$startDate, $endDate])
                ->where('status', 'approved')
                ->where('cash_register_id', $cash_register_id)
                ->sum('receipt_amount');

            $total_business_loan = BusinessLoanPaymentCancel::whereBetween('cancel_date', [$startDate, $endDate])
                ->where('status', 'approved')
                ->where('cash_register_id', $cash_register_id)
                ->sum('receipt_amount');
            $total =  $total_group_loan + $total_business_loan;
            return $total ?? 0;
        } catch (\Throwable $th) {
            return $th->getMessage();
        }
    }

    public function cancelled_charges($startDate, $endDate, $cash_register_id)
    {
        try {
            $total_group_loan = GroupLoanChargesCancel::with('charges')
                ->whereBetween('approved_date', [$startDate, $endDate])
                ->where('status', 'approved')
                ->where('cash_register_id', $cash_register_id)
                ->get()
                ->sum(function ($item) {
                    return $item->charges->charge_amount ?? 0;
                });

            $total_business_loan = BusinessLoanChargesCancel::with('charges')
                ->whereBetween('approved_date', [$startDate, $endDate])
                ->where('status', 'approved')
                ->where('cash_register_id', $cash_register_id)
                ->get()
                ->sum(function ($item) {
                    return $item->charges->charge_amount ?? 0;
                });
            $total = $total_group_loan + $total_business_loan;
            return $total ?? 0;
        } catch (\Throwable $th) {
            // dd($th);
            return $th->getMessage();
        }
    }
}
