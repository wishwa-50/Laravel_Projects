<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class CustomerPaymentApiController extends Controller
{
    public function getPaymentsByUserAndDate(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'user_id' => 'required|integer',
                'date'    => 'required|date',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Validation failed',
                    'errors'  => $validator->errors(),
                ], 422);
            }

            $userId = (int) $request->user_id;
            $date   = Carbon::parse($request->date)->toDateString();

            $rows = CustomerPayments::query()
                ->where('company_user_id', $userId)
                ->whereDate('date_time', $date)
                ->orderByDesc('id')
                ->get();

            // ✅ Format response: payment + cheque details
            $data = $rows->map(function ($p) {

                $payment = [
                    'id' => $p->id,
                    'date_time' => $p->date_time,

                    'repayment_option' => $p->repayment_option, // individual / bulk / mobile
                    'payment_type' => $p->payment_type,         // cash / bank / cheque
                    'collected_account' => $p->collected_account,

                    // amounts
                    'payble_installment_amount' => (float) ($p->payble_installment_amount ?? 0),
                    'paid_for_loan' => (float) ($p->paid_for_loan ?? 0),
                    'paid_for_saving' => (float) ($p->paid_for_saving ?? 0),
                    'total_paid_amount' => (float) ($p->total_paid_amount ?? 0),

                    'paid_other_charges' => (float) ($p->paid_other_charges ?? 0),
                    'paid_panalty' => (float) ($p->paid_panalty ?? 0),
                    'paid_interest' => (float) ($p->paid_interest ?? 0),
                    'paid_capital' => (float) ($p->paid_capital ?? 0),
                    'paid_payble_saving' => (float) ($p->paid_payble_saving ?? 0),
                    'paid_seperate_saving' => (float) ($p->paid_seperate_saving ?? 0),
                    'paid_recovery' => (float) ($p->paid_recovery ?? 0),

                    // balances after
                    'balances_after' => [
                        'total_othercharges_balance_after' => (float) ($p->total_othercharges_balance_after ?? 0),
                        'total_panalty_after' => (float) ($p->total_panalty_after ?? 0),
                        'total_interest_balance_after' => (float) ($p->total_interest_balance_after ?? 0),
                        'total_capital_balance_after' => (float) ($p->total_capital_balance_after ?? 0),
                        'total_payble_saving_balance_after' => (float) ($p->total_payble_saving_balance_after ?? 0),
                        'total_paid_saving_balance_after' => (float) ($p->total_paid_saving_balance_after ?? 0),
                        'total_recovery_balance_after' => (float) ($p->total_recovery_balance_after ?? 0),
                        'total_pending_balance_after' => (float) ($p->total_pending_balance_after ?? 0),
                        'total_arears_balance_after_pay' => (float) ($p->total_arears_balance_after_pay ?? 0),
                    ],

                    // arrears breakdown
                    'arrears_breakdown' => [
                        'arears_paid_amount' => (float) ($p->arears_paid_amount ?? 0),
                        'normal_paid_amount' => (float) ($p->normal_paid_amount ?? 0),
                        'over_paid_amount' => (float) ($p->over_paid_amount ?? 0),
                        'paid_status_type' => $p->paid_status_type, // under/over/normal
                    ],

                    // status
                    'payment_processed_status' => $p->payment_processed_status,
                    'payment_reversal_status' => $p->payment_reversal_status,
                    'payment_reversal_reason' => $p->payment_reversal_reason,
                    'payment_reversal_date_time' => $p->payment_reversal_date_time,

                    // relations/refs
                    'center_id' => $p->center_id,
                    'route_id' => $p->route_id,
                    'company_user_id' => $p->company_user_id,
                    'customer_loan_id' => $p->customer_loan_id,
                    'payment_reversal_userid' => $p->payment_reversal_userid,

                    // images (optional)
                    'image_filepath' => $p->image_filepath ? asset($p->image_filepath) : null,
                ];

                // ✅ Cheque details only if payment_type == cheque
                $cheque = null;
                if (strtolower((string)$p->payment_type) === 'cheque') {
                    $cheque = [
                        'cheque_no' => $p->cheque_no,
                        'name_on_the_cheque' => $p->name_on_the_cheque,
                        'cheque_date' => $p->cheque_date,
                        'cheque_type' => $p->cheque_type, // crossed / bearer
                        'cheque_receipt_image_path' => $p->cheque_receipt_image_path
                            ? asset($p->cheque_receipt_image_path)
                            : null,
                    ];
                }

                return [
                    'payment' => $payment,
                    'cheque'  => $cheque,
                ];
            });

            return response()->json([
                'status'  => true,
                'message' => 'Payment list fetched successfully',
                'count'   => $data->count(),
                'data'    => $data,
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Server Error',
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}