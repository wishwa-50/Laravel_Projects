<?php

namespace Modules\GroupLoan\app\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Yajra\DataTables\DataTables;
use App\Traits\ArrearsCalculations;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\Branch;
use Illuminate\Http\RedirectResponse;
use Modules\GroupLoan\app\Models\GroupLoanFacilityDetail;
use Modules\GroupLoan\app\Traits\GroupLoanFutureScheduleTotal;

class NPLReportController extends Controller
{
    use ArrearsCalculations, GroupLoanFutureScheduleTotal;

    public function nplReport(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $startDate = null;
                    $endDate = null;

                    if ($request->filled('to')) {
                        $dates = explode(' to ', $request->to);
                        if (count($dates) === 2) {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[1])->endOfDay();
                        } else {
                            $startDate = Carbon::parse($dates[0])->startOfDay();
                            $endDate = Carbon::parse($dates[0])->endOfDay();
                        }
                    }
                    $query = GroupLoanFacilityDetail::with(
                        'customer',
                        'customer.gsd',
                        'customer.city',
                        'customer.district',
                        'customer.branch',
                        'customer.family_details.center',
                        'customer.last_family_detail_micro',
                        'products',
                        'payment_transaction_summaries',
                        'customer.group_loan_credit_evaluation.sector',
                        'customer.group_loan_credit_evaluation.sector.category',
                        'customer.group_loan_credit_evaluation.sector.sub_sector',
                        'latest_facility_followup'
                    )->when($request->branch_id != 'all', function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('branch_id', $request->branch_id);
                        });
                    })
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('facility_code', $request->facility_code);
                        })
                        ->when($request->filled('nic'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('nic', $request->nic);
                            });
                        })
                        ->when($request->center != 'all', function ($query) use ($request) {
                            $query->whereHas('customer.family_details.center', function ($query) use ($request) {
                                $query->where('id', $request->center);
                            });
                        })
                        ->when($request->fdo != 'all', function ($query) use ($request) {
                            $query->whereHas('customer.family_details.center.has_fdo', function ($query) use ($request) {
                                $query->where('fdo_id', $request->fdo);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereBetween('grunting_date', [$startDate, $endDate]);
                        });
                } else {
                    $query = [];
                }

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('outstanding', function ($query) {
                        return $this->calculateGrossOutstanding($query);
                    })
                    ->addColumn('total_arrears', function ($query) {
                        $totalArrears = $this->capitalArrears($query) + $this->interestArrears($query);
                        return $totalArrears;
                    })
                    ->addColumn('last_paid', function ($query) {
                        $last_payment = $query->payment_transaction_summaries()
                            ->where('facility_code', $query->facility_code)
                            ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                            ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                            ->latest('id')
                            ->first();
                        return [
                            'amount' => $last_payment ? $last_payment->credit : '0',
                            'date' => $last_payment ? carbon::parse($last_payment->date)->format('Y-m-d') : '-',
                        ];
                    })
                    ->addColumn('total_paid_amount', function ($query) use ($startDate, $endDate) {
                        $sum_of_credit = $query->payment_transaction_summaries
                            ->where('facility_code', $query->facility_code)
                            ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                            ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                            // ->when(isset($startDate) && isset($endDate), function ($q) use ($startDate, $endDate) {
                            //     $q->whereBetween('date', [$startDate, $endDate]);
                            // })
                            ->sum('credit');

                        return $sum_of_credit ?: 0;
                    })

                    ->addColumn('total_due_amount', function ($query) use ($startDate, $endDate) {
                        $sum_of_debit = $query->payment_transaction_summaries
                            ->where('facility_code', $query->facility_code)
                            ->where('payment_type', 'debit')
                            ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                            // ->when(isset($startDate) && isset($endDate), function ($q) use ($startDate, $endDate) {
                            //     $q->whereBetween('date', [$startDate, $endDate]);
                            // })
                            ->sum('debit');

                        return $sum_of_debit ?: 0;
                    })

                    ->rawColumns(['outstanding', 'total_arrears', 'last_paid', 'total_paid_amount', 'total_due_amount'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('grouploan::Reports.npl_report.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    // public function future_due_report(Request $request)
    // {
    //     try {
    //         if ($request->ajax()) {
    //             if ($request->branch_id && $request->to) {
    //                 $startDate = null;
    //                 $endDate = null;

    //                 if ($request->filled('to')) {
    //                     $startDate = Carbon::now();
    //                     $endDate = Carbon::parse($request->to)->endOfDay();
    //                 }

    //                 $months = [];
    //                 $currentDate = $startDate->copy();

    //                 while ($currentDate->lte($endDate)) {
    //                     $monthYear = $currentDate->format('F-Y');
    //                     $months[] = $monthYear;

    //                     $currentDate->addMonth();
    //                 }

    //                 if ($currentDate->isSameMonth($endDate)) {
    //                     $monthYear = $endDate->format('F-Y');
    //                     $months[] = $monthYear;
    //                 }

    //                 $query = GroupLoanFacilityDetail::with(
    //                     'customer',
    //                     'customer.gsd',
    //                     'customer.city',
    //                     'customer.district',
    //                     'customer.branch',
    //                     'customer.family_details.center',
    //                     'customer.last_family_detail_micro',
    //                     'products',
    //                     'payment_transaction_summaries',
    //                     'customer.group_loan_credit_evaluation.sector',
    //                     'customer.group_loan_credit_evaluation.sector.category',
    //                     'customer.group_loan_credit_evaluation.sector.sub_sector',
    //                     'latest_facility_followup'
    //                 )->where('facility_status', 'activated')
    //                     ->when($request->branch_id != 'all', function ($query) use ($request) {
    //                         $query->whereHas('customer', function ($query) use ($request) {
    //                             $query->where('branch_id', $request->branch_id);
    //                         });
    //                     });
    //             } else {
    //                 $query = [];
    //             }

    //             return DataTables::of($query)
    //                 ->addIndexColumn()
    //                 ->addColumn('outstanding', function ($query) {
    //                     return $this->calculateGrossOutstanding($query);
    //                 })
    //                 ->addColumn('total_arrears', function ($query) {
    //                     $totalArrears = $this->capitalArrears($query) + $this->interestArrears($query);
    //                     return $totalArrears;
    //                 })
    //                 ->addColumn('last_paid', function ($query) {
    //                     $last_payment = $query->payment_transaction_summaries()
    //                         ->where('facility_code', $query->facility_code)
    //                         ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
    //                         ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
    //                         ->latest('id')
    //                         ->first();
    //                     return [
    //                         'amount' => $last_payment ? $last_payment->credit : '0',
    //                         'date' => $last_payment ? carbon::parse($last_payment->date)->format('Y-m-d') : '-',
    //                     ];
    //                 })
    //                 ->addColumn('facility_status', function ($data) {
    //                     $statusColors = [
    //                         'pending' => 'bg-warning',
    //                         'canceled' => 'bg-danger',
    //                         'pending-cancel' => 'bg-warning',
    //                         'reject-cancel' => 'bg-dark',
    //                         'activated' => 'bg-success',
    //                         'matured' => 'bg-info',
    //                         'settled' => 'bg-secondary',
    //                         'write-of' => 'bg-danger',
    //                         'rejected' => 'bg-danger',
    //                     ];

    //                     $status = strtolower($data->facility_status);
    //                     $colorClass = $statusColors[$status] ?? 'bg-light text-dark';

    //                     return '<span class="badge ' . $colorClass . '" style="text-transform: capitalize;">' . ucfirst(str_replace('-', ' ', $status)) . '</span>';
    //                 })
    //                 ->addColumn('total_paid_amount', function ($query) use ($startDate, $endDate) {
    //                     $sum_of_credit = $query->payment_transaction_summaries
    //                         ->where('facility_code', $query->facility_code)
    //                         ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
    //                         ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
    //                         // ->when(isset($startDate) && isset($endDate), function ($q) use ($startDate, $endDate) {
    //                         //     $q->whereBetween('date', [$startDate, $endDate]);
    //                         // })
    //                         ->sum('credit');

    //                     return $sum_of_credit ?: 0;
    //                 })

    //                 ->addColumn('total_due_amount', function ($query) use ($startDate, $endDate) {
    //                     $sum_of_debit = $query->payment_transaction_summaries
    //                         ->where('facility_code', $query->facility_code)
    //                         ->where('payment_type', 'debit')
    //                         ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
    //                         // ->when(isset($startDate) && isset($endDate), function ($q) use ($startDate, $endDate) {
    //                         //     $q->whereBetween('date', [$startDate, $endDate]);
    //                         // })
    //                         ->sum('debit');

    //                     return $sum_of_debit ?: 0;
    //                 })
    //                 ->addColumn('dues', function ($query) use ($months, $startDate, $endDate) {
    //                     $schedule = $this->calculateLoan($query, $startDate, $endDate);
    //                     return [
    //                         'interest_due' => $schedule['total_interest_due_amount'],
    //                         'capital_due' => $schedule['total_capital_due_amount'],
    //                     ];
    //                 })
    //                 ->with('months', $months)
    //                 ->rawColumns(['outstanding', 'total_arrears', 'last_paid', 'total_paid_amount', 'total_due_amount', 'dues', 'facility_status'])
    //                 ->make(true);
    //         }
    //         $user = Auth::user();
    //         if ($user->hasRole('super_admin')) {
    //             $branchs = Branch::all();
    //         } else {
    //             $branchs = Branch::where('id', $user->branch_id)->get();
    //         }
    //         return view('grouploan::Reports.future_due.index', ['branchs' => $branchs]);
    //     } catch (\Throwable $th) {
    //         //throw $th;
    //     }
    // }


    public function future_due_report(Request $request)
{
    try {
        if ($request->ajax()) {
            if ($request->branch_id && $request->to) {
                $startDate = Carbon::now();
                $endDate = Carbon::parse($request->to)->endOfDay();

                $months = [];
                $currentDate = $startDate->copy();

                while ($currentDate->lte($endDate)) {
                    $months[] = $currentDate->format('F-Y');
                    $currentDate->addMonth();
                }

                if ($currentDate->isSameMonth($endDate)) {
                    $months[] = $endDate->format('F-Y');
                }

                $query = GroupLoanFacilityDetail::with([
                    'customer', 'customer.branch', 'products',
                    'payment_transaction_summaries', 'latest_facility_followup'
                ])
                ->where('facility_status', 'activated')
                ->when($request->branch_id != 'all', function ($q) use ($request) {
                    $q->whereHas('customer', function ($q) use ($request) {
                        $q->where('branch_id', $request->branch_id);
                    });
                });
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('outstanding', fn($q) => $this->calculateGrossOutstanding($q))
                    ->addColumn('total_arrears', fn($q) => $this->capitalArrears($q) + $this->interestArrears($q))
                    ->addColumn('total_paid_amount', function ($query) use ($startDate, $endDate) {
                        $sum_of_credit = $query->payment_transaction_summaries
                            ->where('facility_code', $query->facility_code)
                            ->whereIn('payment_type', ['cash', 'cheque', 'transfer'])
                            ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                            // ->when(isset($startDate) && isset($endDate), function ($q) use ($startDate, $endDate) {
                            //     $q->whereBetween('date', [$startDate, $endDate]);
                            // })
                            ->sum('credit');

                        return $sum_of_credit ?: 0;
                    })

                    ->addColumn('total_due_amount', function ($query) use ($startDate, $endDate) {
                        $sum_of_debit = $query->payment_transaction_summaries
                            ->where('facility_code', $query->facility_code)
                            ->where('payment_type', 'debit')
                            ->whereIn('transaction_category', ['weekly_installment', 'by_weekly_installment', 'monthly_installment', 'daily_installment'])
                            // ->when(isset($startDate) && isset($endDate), function ($q) use ($startDate, $endDate) {
                            //     $q->whereBetween('date', [$startDate, $endDate]);
                            // })
                            ->sum('debit');

                        return $sum_of_debit ?: 0;
                    })
                    ->addColumn('dues', function ($query) use ($months, $startDate, $endDate) {
                        $schedule = $this->calculateLoan($query, $startDate, $endDate);
                        return [
                            'interest_due' => $schedule['total_interest_due_amount'],
                            'capital_due' => $schedule['total_capital_due_amount'],
                        ];
                    })
                    ->addColumn('last_paid', function ($q) {
                        $lastPayment = $q->payment_transaction_summaries()
                            ->where('facility_code', $q->facility_code)
                            ->latest('id')->first();

                        return [
                            'amount' => $lastPayment ? $lastPayment->credit : '0',
                            'date' => $lastPayment ? Carbon::parse($lastPayment->date)->format('Y-m-d') : '-',
                        ];
                    })
                    ->with('months', $months)
                    ->make(true);
            }

        }
        $user = Auth::user();
        if ($user->hasRole('super_admin')) {
            $branchs = Branch::all();
        } else {
            $branchs = Branch::where('id', $user->branch_id)->get();
        }
        return view('grouploan::Reports.future_due.index', ['branchs' => $branchs]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

    public function repaymentSheetReport(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id && $request->to) {
                    $date = null;

                    if ($request->filled('to')) {
                        $date = Carbon::parse($request->to)->format('Y-m-d');
                    }
                    $query = GroupLoanFacilityDetail::with(
                        'customer.last_family_detail_micro',
                        'mapping.group'
                    )

                        ->where('facility_type', 'micro')
                        ->whereIn('facility_status', ['activated', 'matured'])
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->center != 'all', function ($query) use ($request) {
                            $query->whereHas('customer.last_family_detail_micro.center', function ($query) use ($request) {
                                $query->where('id', $request->center);
                            });
                        })
                        ->when($request->fdo != 'all', function ($query) use ($request) {
                            $query->whereHas('customer.last_family_detail_micro.center.has_fdo', function ($query) use ($request) {
                                $query->where('fdo_id', $request->fdo);
                            });
                        })
                        ->when($request->to, function ($query) use ($date) {
                            $query->where('due_date', '=', $date);
                        })->join('group_mappings', 'group_loan_facility_details.facility_code', '=', 'group_mappings.facility_code')
                        ->join('group_mapping_groups', 'group_mappings.group_id', '=', 'group_mapping_groups.id')
                        ->orderBy('group_mapping_groups.group_code')
                        ->get();
                } else {
                    $query = [];
                }

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('outstanding', function ($query) {
                        return $this->calculateGrossOutstanding($query);
                    })
                    ->rawColumns(['outstanding'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('grouploan::Reports.repayment_sheet.index', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }
}
