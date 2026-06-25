<?php

namespace Modules\Pawning\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Customer\app\Models\Customer;
use Modules\Pawning\app\Http\Requests\LoanApprovalRequest;
use Modules\Pawning\app\Models\PawningFollowUp;
use Modules\Pawning\app\Models\PawningLoan;
use Modules\Pawning\app\Models\PawningLoanTransaction;
use Modules\Pawning\app\Models\PawningPayment;
use Modules\Pawning\app\Traits\LoanCalculation;
use Yajra\DataTables\DataTables;

class ReportController extends Controller
{
    use LoanCalculation;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pawning::index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pawning::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        //
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('pawning::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('pawning::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): RedirectResponse
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
    public function loanDetailsReport(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = PawningLoan::with(
                    'customer',
                    'product.early_settlements',
                    'type',
                    'articles.conditions.condition_names',
                    'articles.category',
                    'articles.sub_category',
                    'articles.actual_ct',
                    'articles.densimeter_ct',
                    'product.rates',
                    'product.charges.charge',
                    'period'
                )
                    ->latest('id')
                    ->when($request->branch_id != 'all', function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id);
                    })
                    ->when($request->filled('from'), function ($query) use ($request) {
                        $query->whereDate('created_at', '>=', $request->from);
                    })
                    ->when($request->filled('to'), function ($query) use ($request) {
                        $query->whereDate('created_at', '<=', $request->to);
                    })
                    ->when($request->filled('loan_code'), function ($query) use ($request) {
                        $query->where('code', $request->loan_code);
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        });
                    })
                    ->when($request->filled('customer_code'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('code', $request->customer_code);
                        });
                    });
                if ($request->has('search') && !empty($request->input('search')['value'])) {
                    $searchValue = $request->input('search')['value'];

                    $query->when($searchValue, function ($subquery) use ($searchValue) {
                        $subquery->orWhereHas('customer', function ($query) use ($searchValue) {
                            $query->where('name_with_initial', 'like', '%' . $searchValue . '%');
                        })
                            ->orWhereHas('customer', function ($query) use ($searchValue) {
                                $query->where('code', 'like', '%' . $searchValue . '%');
                            })
                            ->orWhereHas('product', function ($query) use ($searchValue) {
                                $query->where('product_id', 'like', '%' . $searchValue . '%');
                            })
                            ->orWhere('code', 'like', '%' . $searchValue . '%')
                            ->orWhere('max_loan_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('loan_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('interest_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('created_date', 'like', '%' . $searchValue . '%');
                    });
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('name_with_initial', function ($row) {
                        return $row->customer->name_with_initial ?? '';
                    })
                    ->addColumn('nic', function ($row) {
                        return $row->customer->nic ?? '';
                    })
                    ->addColumn('product_name', function ($row) {
                        return $row->product->name ?? '';
                    })
                    ->addColumn('customer_code', function ($row) {
                        return $row->customer->code ?? '';
                    })
                    ->addColumn('is_approved', function ($row) {
                        return $row->is_approved == 1 ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-warning">Pending</span>';
                    })
                    ->addColumn('loan_status', function ($row) {
                        $loan_status = '<span class="badge bg-warning">Pending</span>';
                        if ($row->loan_status == 1) {
                            $loan_status = '<span class="badge bg-primary">Active</span>';
                        }
                        if ($row->loan_status == 2) {
                            $loan_status = '<span class="badge bg-danger">Canceled</span>';
                        }
                        if ($row->loan_status == 3) {
                            $loan_status = '<span class="badge bg-warning">Matured</span>';
                        }
                        if ($row->loan_status == 4) {
                            $loan_status = '<span class="badge bg-secondary">Settled</span>';
                        }
                        if ($row->loan_status == 5) {
                            $loan_status = '<span class="badge bg-danger">Rejected</span>';
                        }
                        if ($row->loan_status == 6) {
                            $loan_status = '<span class="badge bg-warning">Pending Cancel</span>';
                        }
                        return $loan_status;
                    })
                    ->addColumn('is_cash_issue', function ($row) {
                        return $row->is_cash_issue == 1 ? '<span class="badge bg-dark">Cash issued</span>' : '<span class="badge bg-warning">Pending</span>';
                    })
                    ->addColumn('action', function ($row) {
                        $buttons = '';
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanContentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($row) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        return $buttons;
                    })
                    ->rawColumns(['action', 'is_approved', 'loan_status', 'is_cash_issue'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('pawning::report.loans', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function customerDetails(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->branch_id) {
                    $startDate = null;
                    $endDate = null;

                    if ($request->filled('to')) {
                        $dates = explode(' to ', $request->to);
                        if (count($dates) === 2) {
                            $startDate = Carbon::parse($dates[0])->startOfDay()->format('Y-m-d');
                            $endDate = Carbon::parse($dates[1])->endOfDay()->format('Y-m-d');
                        }
                    }
                    // $query = PawningLoan::with('customer.branch.centers', 'customer.title', 'customer.province.district', 'customer.gsd', 'customer.city');
                    // dd($query->get());

                    $query = PawningLoan::with('customer.branch.centers', 'customer.title', 'customer.province.district', 'customer.gsd', 'customer.city')
                        ->when($request->filled('facility_code'), function ($query) use ($request) {
                            $query->where('code', $request->facility_code);
                        })
                        ->when($request->branch_id != 'all', function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('branch_id', $request->branch_id);
                            });
                        })
                        ->when($request->filled('nic'), function ($query) use ($request) {
                            $query->whereHas('customer', function ($query) use ($request) {
                                $query->where('nic', $request->nic);
                            });
                        })
                        ->when(isset($startDate) && isset($endDate), function ($query) use ($startDate, $endDate) {
                            $query->whereHas('customer', function ($query) use ($startDate, $endDate) {
                                $query->whereBetween('created_at', [$startDate, $endDate]);
                            });
                        })
                        ->select('customer_id', DB::raw('MAX(code) as facility_code'), DB::raw('MAX(created_at) as created_at')) // Use aggregate functions
                        ->groupBy('customer_id');
                } else {
                    $query = [];
                }
                return \Yajra\DataTables\DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('date_time', function ($query) {
                        return $query->created_at->format('d-m-Y H:i:s');
                    })
                    ->addColumn('image', function ($query) {
                        $imageUrl = asset('storage/' . $query->customer->image);
                        $html = '<div class="image-zoom-container">';
                        $html .= '<img src="' . $imageUrl . '" alt="Image" class="avatar-sm rounded-circle enlarge-on-hover">';
                        $html .= '</div>';
                        return $html;
                    })
                    ->addColumn('action', function ($query) {
                        $buttons = '';
                        if (auth()->user()->can('customer-customer-customer-view')) {
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show my-1" data-data=\'' . json_encode($query) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        return $buttons;
                    })

                    ->rawColumns(['image', 'action'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branchs = Branch::all();
            } else {
                $branchs = Branch::where('id', $user->branch_id)->get();
            }
            return view('pawning::report.customers', ['branchs' => $branchs]);
        } catch (\Throwable $th) {
            //throw $th;
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function receiptSummay(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = PawningLoanTransaction::with('loan', 'loan.customer', 'payment')
                    ->whereIn('transaction_type', ['MI'])
                    ->where('transaction_status', 1)
                    ->latest('id');
                if (auth()->user()->getRoleNames()[0] != 'Super Admin') {
                    $query->whereHas('loan', function ($query) {
                        $query->where('branch_id', auth()->user()->branch_id);
                    });
                }
                $query->when($request->filled('loan_code'), function ($query) use ($request) {
                    $query->whereHas('loan', fn($query) => $query->where('code', $request->loan_code));
                })
                    ->when($request->filled('cus_code'), function ($query) use ($request) {
                        $query->whereHas('loan.customer', fn($query) => $query->where('code', $request->cus_code));
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('loan.customer', fn($query) => $query->where('nic', $request->nic));
                    })
                    ->when($request->filled('date_from'), function ($query) use ($request) {
                        $query->whereBetween('created_date', [
                            $request->date_from . ' 00:00:00', // Start of the day
                            $request->date_to . ' 23:59:59' // End of today
                        ]);
                    });

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function ($query) {
                        static $id  = 1;
                        return $id++;
                    })
                    ->make(true);
            }
            return view('pawning::report.recipt_summary');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function dailySummay(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->date == "") {
                    return response()->json(['message' => "please select a date", 'status' => false], 422);
                }
                $data = PawningLoanTransaction::with('loan.articles')
                    ->whereDate('created_at', $request->date)
                    ->whereHas('loan', function ($query) use ($request) {
                        $query->whereNotIn('loan_status', [0, 2, 5])
                            ->where('branch_id', auth()->user()->branch_id);
                    })
                    ->get();

                $settel_data = PawningLoanTransaction::with('loan.articles')
                    ->whereHas('loan', function ($query) use ($request) {
                        $query->whereIn('loan_status', [4])
                            ->where('branch_id', auth()->user()->branch_id)
                            ->where('settled_date', $request->date);
                    })
                    ->get();

                $loans = PawningLoan::with('product', 'articles')->whereDate('created_at', $request->date)
                    ->whereNotIn('loan_status', [0, 2, 5])
                    ->where('branch_id', auth()->user()->branch_id)
                    ->get();
                $redemption = PawningLoan::whereIn('loan_status', [4])
                    ->where('settled_date', $request->date)
                    ->where('branch_id', auth()->user()->branch_id)
                    ->get();
                $granting_weight = 0;
                $redemption_weight = 0;
                foreach ($loans as $loan) {
                    foreach ($loan->articles as $article) {
                        $granting_weight += $article->net_Weight;
                    }
                }
                foreach ($redemption as $loan) {
                    foreach ($loan->articles as $article) {
                        $redemption_weight += $article->net_Weight;
                    }
                }
                $serviceCharges = 0;
                $branch_name = Branch::find(auth()->user()->branch_id)->name ?? "";
                $grantingAmount = $loans->sum('loan_amount') ?? 0;
                $settlementAmount = $redemption->sum('loan_amount') ?? 0;
                $settlement_no_tickets = $redemption->count() ?? 0;
                $renew_loan = $data->where('receipt_status', 'Renew')->sum('interest_amount') ?? 0;
                $enhance_loan = $data->sum('capital_amount');
                $over_due = $data->sum('od_amount') ?? 0;
                $capital_blance = $grantingAmount - ($data->sum('capital_amount') ?? 0 + $enhance_loan ?? 0 - $settlementAmount ?? 0);
                $balance_weight = $granting_weight - $redemption_weight;

                $no_of_tickets_capital = $data->where('capital_amount', '>', '0')->groupBy('loan_id')->count();
                $loanCount = $loans->count() ?? 0;
                $no_of_receipt = $data->count();
                // $wave_off_interest =0;
                // $wave_off_interet = $wave_off_interest->sum('discount_amount') ?? 0;
                $total_receipt_amount = $data->sum('transaction_amount');
                $outstanding_Weight = 0;

                $interest = $data->sum('interest_amount') ?? 0;
                $loan_am = 0;
                $serviceCharges_rates = 0;
                foreach ($loans as $loan) {
                    $loan_am = $loan->loan_amount;
                    foreach ($loan->product->charges as $charge) {
                        if ($loan->product->charge_status == 0) {
                            $serviceCharges += $charge->amount;
                        }
                    }

                    foreach ($loan->product->charges as $charge) {
                        if ($loan->product->charge_status == 1) {
                            $serviceCharges_rates += $loan_am * $charge->amount / 100;
                        }
                    }
                }

                $outstanding_data = PawningLoan::with('product', 'articles')
                    ->whereNotIn('loan_status', [0, 2, 5])
                    ->where('branch_id', auth()->user()->branch_id)
                    ->get();
                foreach ($outstanding_data as $loan) {
                    foreach ($loan->articles as $article) {
                        $outstanding_Weight += $article->net_Weight;
                    }
                }
                $ids = [];
                foreach ($loans as $loan_data) {
                    $ids[] = $loan_data->id;
                }

                $loan_charges = PawningLoanTransaction::whereIn('loan_id', $ids)->get();
                $loan_latter_charges = $loan_charges->sum('latter_charge');
                $laon_other_charges = $loan_charges->sum('other_charge');

                $other_charges = $data->sum('early_settlement_fee') ?? 0;
                $capitalOutstanding = PawningLoan::where('loan_status', 1)->sum('capital_balance_amount') ?? 0;
                $outstanding_tickets = PawningLoan::where('loan_status', 1)->count() ?? 0;
                $portfolio = $grantingAmount - ($settlementAmount + $enhance_loan);
                if ($capitalOutstanding == 0) {
                    $outstanding_tickets = 0;
                    $outstanding_Weight = 0;
                }
                return response()->json([
                    'no_of_tickets' => $loanCount,
                    'granting_amount' => $grantingAmount,
                    'settlement_amount' => number_format($settlementAmount, 2),
                    'settlement_no_tickets' => $settlement_no_tickets,
                    'branch_name' => $branch_name,
                    'renew_loan' => number_format($renew_loan, 2),
                    'enhance_loan' => number_format($enhance_loan, 2),
                    'over_due' => $over_due,
                    'capital_blance' => number_format($capital_blance, 2),
                    'balance_weight' => $balance_weight,
                    'no_of_tickets_capital' => $no_of_tickets_capital,
                    'no_of_receipt' => $no_of_receipt,
                    'total_receipt_amount' => number_format($total_receipt_amount, 2),
                    'wave_off_interet' => 0,
                    'serviceCharges' => number_format($serviceCharges + $serviceCharges_rates, 2),
                    'interest' => number_format($interest, 2),
                    'other_charges' => number_format($other_charges + $loan_latter_charges + $laon_other_charges, 2),
                    'capitalOutstanding' => number_format($capitalOutstanding, 2),
                    'outstanding_tickets' => $outstanding_tickets,
                    'outstanding_Weight' => $outstanding_Weight,
                    'portfolio' => number_format($portfolio, 2),
                    'total_other_charge' => $loans->sum('total_other_charge') ?? 0,
                    'total_latter_charge' => $loans->sum('total_latter_charge') ?? 0
                ]);
            }
            return view('pawning::report.daily_summary');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function monthlySummay(Request $request)
    {
        try {
            if ($request->ajax()) {
                if ($request->month == "") {
                    return response()->json(['message' => "please select a month", 'status' => false], 422);
                }
                $monthString = $request->month;
                $firstDayOfMonth = Carbon::parse($monthString)->firstOfMonth();
                $lastDayOfMonth = Carbon::parse($monthString)->endOfMonth();
                $startOfMonth = $firstDayOfMonth->toDateString();
                $endOfMonth = $lastDayOfMonth->toDateString();

                $data = PawningLoanTransaction::with('loan.articles')
                    ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                    ->whereHas('loan', function ($query) use ($request) {
                        $query->whereNotIn('loan_status', [0, 2, 5])
                            ->where('branch_id', auth()->user()->branch_id);
                    })
                    ->get();
                $settel_data = PawningLoanTransaction::with('loan.articles')
                    ->whereHas('loan', function ($query) use ($startOfMonth, $endOfMonth) {
                        $query->whereIn('loan_status', [4])
                            ->where('branch_id', auth()->user()->branch_id)
                            ->whereBetween('settled_date', [$startOfMonth, $endOfMonth]);
                    })
                    ->get();

                $loans = PawningLoan::with('product', 'articles')
                    ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
                    ->whereNotIn('loan_status', [0, 2, 5])
                    ->where('branch_id', auth()->user()->branch_id)
                    ->get();
                $redemption = PawningLoan::whereIn('loan_status', [4])
                    ->whereBetween('settled_date', [$startOfMonth, $endOfMonth])
                    ->where('branch_id', auth()->user()->branch_id)
                    ->get();
                $granting_weight = 0;
                $redemption_weight = 0;
                foreach ($loans as $loan) {
                    foreach ($loan->articles as $article) {
                        $granting_weight += $article->net_Weight;
                    }
                }
                foreach ($redemption as $loan) {
                    foreach ($loan->articles as $article) {
                        $redemption_weight += $article->net_Weight;
                    }
                }
                $serviceCharges = 0;
                $branch_name = Branch::find(auth()->user()->branch_id)->name ?? "";
                $grantingAmount = $loans->sum('loan_amount') ?? 0;
                $settlementAmount = $redemption->sum('loan_amount') ?? 0;
                $settlement_no_tickets = $redemption->count() ?? 0;
                $renew_loan = $data->where('receipt_status', 'Renew')->sum('interest_amount') ?? 0;
                $enhance_loan = $data->sum('capital_amount');
                $over_due = $data->sum('od_amount') ?? 0;
                $capital_blance = $grantingAmount - ($data->sum('capital_amount') ?? 0 + $enhance_loan ?? 0 - $settlementAmount ?? 0);
                $balance_weight = $granting_weight - $redemption_weight;
                $no_of_tickets_capital = $data->where('capital_amount', '>', '0')->groupBy('loan_id')->count();
                $loanCount = $loans->count() ?? 0;
                $no_of_receipt = $data->count();
                // $wave_off_interest = PaymentDiscount::whereBetween('created_at', [$startOfMonth, $endOfMonth])->get();
                // $wave_off_interet = $wave_off_interest->sum('discount_amount') ?? 0;
                $total_receipt_amount = $data->sum('transaction_amount');
                $outstanding_Weight = 0;
                $interest = $data->sum('interest_amount') ?? 0;
                $serviceCharges_rates = 0;
                $loan_am = 0;
                foreach ($loans as $loan) {
                    $loan_am = $loan->loan_amount;
                    foreach ($loan->product->charges as $charge) {
                        if ($loan->product->charge_status == 0) {
                            $serviceCharges += $charge->amount;
                        }
                    }

                    foreach ($loan->product->charges as $charge) {
                        if ($loan->product->charge_status == 1) {
                            $serviceCharges_rates += $loan_am * $charge->amount / 100;
                        }
                    }
                }

                $outstanding_data = PawningLoan::with('product', 'articles')
                    ->whereNotIn('loan_status', [0, 2, 5])
                    ->where('branch_id', auth()->user()->branch_id)
                    ->get();
                foreach ($outstanding_data as $loan) {
                    foreach ($loan->articles as $article) {
                        $outstanding_Weight += $article->net_Weight;
                    }
                }

                $ids = [];
                foreach ($loans as $loan_data) {
                    $ids[] = $loan_data->id;
                }

                $loan_charges = PawningLoanTransaction::whereIn('loan_id', $ids)->get();
                $loan_latter_charges = $loan_charges->sum('latter_charge');
                $laon_other_charges = $loan_charges->sum('other_charge');

                $other_charges = $data->sum('early_settlement_fee') ?? 0;
                $capitalOutstanding = PawningLoan::where('loan_status', 1)->sum('capital_balance_amount') ?? 0;
                $outstanding_tickets = PawningLoan::where('loan_status', 1)->count() ?? 0;
                $portfolio = $grantingAmount - ($settlementAmount + $enhance_loan);
                if ($capitalOutstanding == 0) {
                    $outstanding_tickets = 0;
                    $outstanding_Weight = 0;
                }
                return response()->json([
                    'no_of_tickets' => $loanCount,
                    'granting_amount' => $grantingAmount,
                    'settlement_amount' => number_format($settlementAmount, 2),
                    'settlement_no_tickets' => $settlement_no_tickets,
                    'branch_name' => $branch_name,
                    'renew_loan' => $renew_loan,
                    'enhance_loan' => number_format($enhance_loan, 2),
                    'over_due' => $over_due,
                    'capital_blance' => number_format($capital_blance, 2),
                    'balance_weight' => $balance_weight,
                    'no_of_tickets_capital' => $no_of_tickets_capital,
                    'no_of_receipt' => $no_of_receipt,
                    'total_receipt_amount' => number_format($total_receipt_amount, 2),
                    'wave_off_interet' => 0,
                    'serviceCharges' => number_format($serviceCharges + $serviceCharges_rates, 2),
                    'interest' => number_format($interest, 2),
                    'other_charges' => number_format($other_charges + $loan_latter_charges + $laon_other_charges, 2),
                    'capitalOutstanding' => number_format($capitalOutstanding, 2),
                    'outstanding_tickets' => $outstanding_tickets,
                    'outstanding_Weight' => $outstanding_Weight,
                    'portfolio' => number_format($portfolio, 2),
                    'total_other_charge' => $loans->sum('total_other_charge') ?? 0,
                    'total_latter_charge' => $loans->sum('total_latter_charge') ?? 0
                ]);
            }
            return view('pawning::report.monthly_summary');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function fulldetails(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = PawningLoan::with(
                    'customer',
                    'product.early_settlements',
                    'type',
                    'articles.conditions.condition_names',
                    'articles.category',
                    'articles.sub_category',
                    'articles.actual_ct',
                    'articles.densimeter_ct',
                    'product.rates',
                    'product.charges.charge',
                    'period'
                )
                    ->latest('id')
                    ->when($request->filled('from'), function ($query) use ($request) {
                        $query->whereDate('created_at', '>=', $request->from);
                    })
                    ->when($request->filled('to'), function ($query) use ($request) {
                        $query->whereDate('created_at', '<=', $request->to);
                    })
                    ->when($request->filled('loan_code'), function ($query) use ($request) {
                        $query->where('code', $request->loan_code);
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        });
                    })
                    ->when($request->filled('customer_code'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('code', $request->customer_code);
                        });
                    });
                if ($request->has('search') && !empty($request->input('search')['value'])) {
                    $searchValue = $request->input('search')['value'];

                    $query->when($searchValue, function ($subquery) use ($searchValue) {
                        $subquery->orWhereHas('customer', function ($query) use ($searchValue) {
                            $query->where('name_with_initial', 'like', '%' . $searchValue . '%');
                        })
                            ->orWhereHas('customer', function ($query) use ($searchValue) {
                                $query->where('code', 'like', '%' . $searchValue . '%');
                            })
                            ->orWhereHas('product', function ($query) use ($searchValue) {
                                $query->where('product_id', 'like', '%' . $searchValue . '%');
                            })
                            ->orWhere('code', 'like', '%' . $searchValue . '%')
                            ->orWhere('max_loan_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('loan_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('interest_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('created_date', 'like', '%' . $searchValue . '%');
                    });
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('name_with_initial', function ($row) {
                        return $row->customer->name_with_initial ?? '';
                    })
                    ->addColumn('nic', function ($row) {
                        return $row->customer->nic ?? '';
                    })
                    ->addColumn('product_name', function ($row) {
                        return $row->product->name ?? '';
                    })
                    ->addColumn('customer_code', function ($row) {
                        return $row->customer->code ?? '';
                    })
                    ->addColumn('is_approved', function ($row) {
                        return $row->is_approved == 1 ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-warning">Pending</span>';
                    })
                    ->addColumn('loan_status', function ($row) {
                        $loan_status = '<span class="badge bg-warning">Pending</span>';
                        if ($row->loan_status == 1) {
                            $loan_status = '<span class="badge bg-primary">Active</span>';
                        }
                        if ($row->loan_status == 2) {
                            $loan_status = '<span class="badge bg-danger">Canceled</span>';
                        }
                        if ($row->loan_status == 3) {
                            $loan_status = '<span class="badge bg-warning">Matured</span>';
                        }
                        if ($row->loan_status == 4) {
                            $loan_status = '<span class="badge bg-secondary">Settled</span>';
                        }
                        if ($row->loan_status == 5) {
                            $loan_status = '<span class="badge bg-danger">Rejected</span>';
                        }
                        if ($row->loan_status == 6) {
                            $loan_status = '<span class="badge bg-warning">Pending Cancel</span>';
                        }
                        return $loan_status;
                    })
                    ->addColumn('is_cash_issue', function ($row) {
                        return $row->is_cash_issue == 1 ? '<span class="badge bg-dark">Cash issued</span>' : '<span class="badge bg-warning">Pending</span>';
                    })
                    ->addColumn('action', function ($row) {
                        $buttons = '';
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanContentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($row) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        return $buttons;
                    })
                    ->rawColumns(['action', 'is_approved', 'loan_status', 'is_cash_issue'])
                    ->make(true);
            }
            return view('pawning::report.fullDetails');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function search_receipt_details(Request $request)
    {
        try {
            $receiptDetails = PawningLoanTransaction::with('loan', 'loan.customer', 'payment')
                ->whereIn('transaction_type', ['PP', 'MI'])
                ->where('transaction_status', 1)
                ->when($request->filled('loan_code'), function ($query) use ($request) {
                    $query->whereHas('loan', function ($query) use ($request) {
                        $query->where('code', $request->loan_code);
                    });
                })
                ->when($request->filled('cus_code'), function ($query) use ($request) {
                    $query->whereHas('loan.customer', function ($query) use ($request) {
                        $query->where('code', $request->cus_code);
                    });
                })
                ->when($request->filled('nic'), function ($query) use ($request) {
                    $query->whereHas('loan.customer', function ($query) use ($request) {
                        $query->where('nic', $request->nic);
                    });
                })
                ->when($request->filled('date_from'), function ($query) use ($request) {
                    $query->whereDate('created_date', '>=', $request->date_from);
                })
                ->when($request->filled('date_to'), function ($query) use ($request) {
                    $query->whereDate('created_date', '<=', $request->date_to);
                })
                ->get();
            $receiptDetails = $receiptDetails ? $receiptDetails : null;

            return response()->json(['receiptDetails' => $receiptDetails]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function article_register(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = PawningLoan::with(
                    'customer',
                    'product.early_settlements',
                    'type',
                    'articles.conditions.condition_names',
                    'articles.category',
                    'articles.sub_category',
                    'articles.actual_ct',
                    'articles.densimeter_ct',
                    'product.rates',
                    'product.charges.charge',
                    'period'
                )
                    ->latest('id')
                    ->when($request->filled('from'), function ($query) use ($request) {
                        $query->whereDate('created_at', '>=', $request->from);
                    })
                    ->when($request->filled('to'), function ($query) use ($request) {
                        $query->whereDate('created_at', '<=', $request->to);
                    })
                    ->when($request->filled('loan_code'), function ($query) use ($request) {
                        $query->where('code', $request->loan_code);
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        });
                    })
                    ->when($request->filled('customer_code'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('code', $request->customer_code);
                        });
                    });
                if ($request->has('search') && !empty($request->input('search')['value'])) {
                    $searchValue = $request->input('search')['value'];

                    $query->when($searchValue, function ($subquery) use ($searchValue) {
                        $subquery->orWhereHas('customer', function ($query) use ($searchValue) {
                            $query->where('name_with_initial', 'like', '%' . $searchValue . '%');
                        })
                            ->orWhereHas('customer', function ($query) use ($searchValue) {
                                $query->where('code', 'like', '%' . $searchValue . '%');
                            })
                            ->orWhereHas('product', function ($query) use ($searchValue) {
                                $query->where('product_id', 'like', '%' . $searchValue . '%');
                            })
                            ->orWhere('code', 'like', '%' . $searchValue . '%')
                            ->orWhere('max_loan_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('loan_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('interest_amount', 'like', '%' . $searchValue . '%')
                            ->orWhere('created_date', 'like', '%' . $searchValue . '%');
                    });
                }
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('name_with_initial', function ($row) {
                        return $row->customer->name_with_initial ?? '';
                    })
                    ->addColumn('nic', function ($row) {
                        return $row->customer->nic ?? '';
                    })
                    ->addColumn('product_name', function ($row) {
                        return $row->product->name ?? '';
                    })
                    ->addColumn('customer_code', function ($row) {
                        return $row->customer->code ?? '';
                    })
                    ->addColumn('is_approved', function ($row) {
                        return $row->is_approved == 1 ? '<span class="badge bg-success">Approved</span>' : '<span class="badge bg-warning">Pending</span>';
                    })
                    ->addColumn('loan_status', function ($row) {
                        $loan_status = '<span class="badge bg-warning">Pending</span>';
                        if ($row->loan_status == 1) {
                            $loan_status = '<span class="badge bg-primary">Active</span>';
                        }
                        if ($row->loan_status == 2) {
                            $loan_status = '<span class="badge bg-danger">Canceled</span>';
                        }
                        if ($row->loan_status == 3) {
                            $loan_status = '<span class="badge bg-warning">Matured</span>';
                        }
                        if ($row->loan_status == 4) {
                            $loan_status = '<span class="badge bg-secondary">Settled</span>';
                        }
                        if ($row->loan_status == 5) {
                            $loan_status = '<span class="badge bg-danger">Rejected</span>';
                        }
                        if ($row->loan_status == 6) {
                            $loan_status = '<span class="badge bg-warning">Pending Cancel</span>';
                        }
                        return $loan_status;
                    })
                    ->addColumn('is_cash_issue', function ($row) {
                        return $row->is_cash_issue == 1 ? '<span class="badge bg-dark">Cash issued</span>' : '<span class="badge bg-warning">Pending</span>';
                    })
                    ->addColumn('action', function ($row) {
                        $buttons = '';
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanContentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($row) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        return $buttons;
                    })
                    ->rawColumns(['action', 'is_approved', 'loan_status', 'is_cash_issue'])
                    ->make(true);
            }
            return view('pawning::report.article_registers');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function redemption_report(Request $request)
    {
        try {
            if ($request->ajax()) {
                $loans = PawningLoan::with('loan_transactions', 'customer')
                    ->where('loan_status', 4)
                    ->when($request->filled('loan_code'), function ($query) use ($request) {
                        $query->where('code', $request->loan_code);
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        });
                    })
                    ->get();
                return response()->json([
                    'loans' => $loans,
                ]);
            }
            return view('pawning::report.redemption_report');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function daily_receipt(Request $request)
    {
        try {
            if ($request->ajax()) {
                $receiptDetails = PawningLoanTransaction::with('loan', 'loan.customer', 'payment')
                    ->whereIn('transaction_type', ['PP', 'MI'])
                    ->where('transaction_status', 1)
                    ->when($request->filled('loan_code'), function ($query) use ($request) {
                        $query->whereHas('loan', function ($query) use ($request) {
                            $query->where('code', $request->loan_code);
                        });
                    })
                    ->when($request->filled('cus_code'), function ($query) use ($request) {
                        $query->whereHas('loan.customer', function ($query) use ($request) {
                            $query->where('code', $request->cus_code);
                        });
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('loan.customer', function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        });
                    })
                    ->when($request->filled('date_from'), function ($query) use ($request) {
                        $query->whereDate('created_date', '>=', $request->date_from);
                    })
                    ->when($request->filled('date_to'), function ($query) use ($request) {
                        $query->whereDate('created_date', '<=', $request->date_to);
                    })
                    ->get();
                $receiptDetails = $receiptDetails ? $receiptDetails : null;

                return response()->json(['receiptDetails' => $receiptDetails]);
            }
            return view('pawning::report.daily_receipt');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function daily_settlement_report(Request $request)
    {
        try {
            if ($request->ajax()) {
                $loans = PawningLoan::with('loan_transactions', 'customer')
                    ->where('loan_status', 4)
                    ->when($request->filled('loan_code'), function ($query) use ($request) {
                        $query->where('code', $request->loan_code);
                    })
                    ->when($request->filled('cus_code'), function ($query) use ($request) {
                        $query->whereHas('loan.customer', function ($query) use ($request) {
                            $query->where('code', $request->cus_code);
                        });
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        });
                    })
                    ->when($request->filled('date_from'), function ($query) use ($request) {
                        $query->whereHas('loan_transactions', function ($query) use ($request) {
                            $query->whereDate('created_at', '>=', $request->date_from);
                        });
                    })
                    ->when($request->filled('date_to'), function ($query) use ($request) {
                        $query->whereHas('loan_transactions', function ($query) use ($request) {
                            $query->whereDate('created_at', '<=', $request->date_to);
                        });
                    })->get();

                return response()->json([
                    'loans' => $loans,
                ]);
            }
            return view('pawning::report.daily_settlement_report');
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function receiptCancellation(Request $request)
    {
        try {

            // $data = Payment::with('loan.customer','cancel_user','cancel_approved_user')->where('payment_status',0)->latest('id');
            // dd($data->get());
            if ($request->ajax()) {
                $data = PawningPayment::with('loan.customer', 'cancel_user_name', 'cancel_approved_user_name')->where('payment_status', 0)->latest('id')
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('loan.customer', function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        });
                    })
                    ->when($request->filled('customer_code'), function ($query) use ($request) {
                        $query->whereHas('loan.customer', function ($query) use ($request) {
                            $query->where('code', $request->customer_code);
                        });
                    })
                    ->when($request->filled('loan_code'), function ($query) use ($request) {
                        $query->whereHas('loan', function ($query) use ($request) {
                            $query->where('code', $request->loan_code);
                        });
                    })
                    ->when($request->filled('from'), function ($query) use ($request) {
                        $query->whereDate('created_at', '>=', $request->from);
                    })
                    ->when($request->filled('to'), function ($query) use ($request) {
                        $query->whereDate('created_at', '<=', $request->to);
                    });
                return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('nic', function ($data) {
                        return $data->loan->customer->nic ?? '';
                    })
                    ->addColumn('loan_code', function ($data) {
                        return $data->loan->code ?? '';
                    })
                    ->addColumn('cus_code', function ($data) {
                        return $data->loan->customer->code ?? '';
                    })
                    ->addColumn('cus_name', function ($data) {
                        return $data->loan->customer->name_with_initial ?? '';
                    })
                    ->addColumn('request_user', function ($data) {
                        return $data->cancel_user_name->name ?? '';
                    })
                    ->addColumn('approved_user', function ($data) {
                        return $data->cancel_approved_user_name->name ?? '';
                    })
                    ->addColumn('date', function ($data) {
                        $carbonInstance = Carbon::parse($data->created_at);
                        return $carbonInstance->format('Y-m-d H:i:s') ?? '';
                    })
                    ->rawColumns([])
                    ->make(true);
            }
            return view('pawning::report.receiptCancellation_report');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function ticketCancellation(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = PawningLoan::with(
                    'customer',
                    'product.early_settlements',
                    'type',
                    'articles.conditions.condition_names',
                    'articles.category',
                    'articles.sub_category',
                    'articles.actual_ct',
                    'articles.densimeter_ct',
                    'product.rates',
                    'product.charges.charge',
                    'period'
                )
                    ->where('loan_status', '2')
                    ->latest('id')
                    ->when($request->filled('from'), function ($query) use ($request) {
                        $query->whereDate('created_at', '>=', $request->from);
                    })
                    ->when($request->filled('to'), function ($query) use ($request) {
                        $query->whereDate('created_at', '<=', $request->to);
                    })
                    ->when($request->filled('loan_code'), function ($query) use ($request) {
                        $query->where('code', $request->loan_code);
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        });
                    })
                    ->when($request->filled('customer_code'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('code', $request->customer_code);
                        });
                    });
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('date', function ($row) {
                        return $row->created_at ?? '';
                    })
                    ->addColumn('name_with_initial', function ($row) {
                        return $row->customer->name_with_initial ?? '';
                    })
                    ->addColumn('nic', function ($row) {
                        return $row->customer->nic ?? '';
                    })
                    ->addColumn('cus_code', function ($row) {
                        return $row->customer->code ?? '';
                    })
                    ->addColumn('address', function ($row) {
                        return $row->customer->address_one . ' ' . $row->customer->address_two ?? '';
                    })
                    ->addColumn('canceled_user_name', function ($row) {
                        return $row->canceled_user_name->name ?? '';
                    })
                    ->addColumn('cancel_request_user_name', function ($row) {
                        return $row->cancel_request_user_name->name ?? '';
                    })
                    ->addColumn('loan_status', function ($row) {
                        $loan_status = '<span class="badge bg-warning">Pending</span>';
                        if ($row->loan_status == 1) {
                            $loan_status = '<span class="badge bg-primary">Active</span>';
                        }
                        if ($row->loan_status == 2) {
                            $loan_status = '<span class="badge bg-danger">Canceled</span>';
                        }
                        if ($row->loan_status == 3) {
                            $loan_status = '<span class="badge bg-warning">Matured</span>';
                        }
                        if ($row->loan_status == 4) {
                            $loan_status = '<span class="badge bg-secondary">Settled</span>';
                        }
                        if ($row->loan_status == 5) {
                            $loan_status = '<span class="badge bg-danger">Rejected</span>';
                        }
                        if ($row->loan_status == 6) {
                            $loan_status = '<span class="badge bg-warning">Pending Cancel</span>';
                        }
                        return $loan_status;
                    })
                    ->addColumn('action', function ($row) {
                        $buttons = '';
                        // if (auth()->user()->can('create-user')) {
                        //     $buttons .= '<a href="' . route('loans.show', $row->id) . '" class="btn btn-info btn-sm" target="_blank">Show</a> ';
                        // }
                        // if (auth()->user()->can('create-user')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanContentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($row) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        // }
                        // if (auth()->user()->can('delete-user')) {
                        if ($row->day_count_early <= 0 && $row->loan_status != 2) {
                            if ($row->loan_status != 4) {
                                $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanApproveRejectModal" class="btn btn-danger btn-sm btn-reject my-1" data-id=\'' . json_encode($row->id) . '\'>Cancel</button> ';
                            }
                        }
                        // }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'is_approved', 'loan_status', 'is_cash_issue'])
                    ->make(true);
            }
            return view('pawning::report.ticketCancellation_report');
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function portfolio_report(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = PawningLoan::with('customer', 'product', 'period_name')
                    ->where('loan_status', '1')
                    ->latest('id')
                    ->when($request->filled('from'), function ($query) use ($request) {
                        $query->whereDate('cash_issue_date', '>=', $request->from);
                    })
                    ->when($request->filled('to'), function ($query) use ($request) {
                        $query->whereDate('cash_issue_date', '<=', $request->to);
                    })
                    ->when($request->filled('loan_code'), function ($query) use ($request) {
                        $query->where('code', $request->loan_code);
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        });
                    })
                    ->when($request->filled('customer_code'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('code', $request->customer_code);
                        });
                    });
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('period', function ($row) {
                        return $row->period_name->period ?? '';
                    })
                    ->addColumn('date', function ($row) {
                        return $row->created_at ?? '';
                    })
                    ->addColumn('name_with_initial', function ($row) {
                        return $row->customer->name_with_initial ?? '';
                    })
                    ->addColumn('cus_code', function ($row) {
                        return $row->customer->code ?? '';
                    })
                    ->addColumn('nic', function ($row) {
                        return $row->customer->nic ?? '';
                    })
                    ->addColumn('address', function ($row) {
                        return $row->customer->permanent_address;
                    })
                    ->addColumn('contact', function ($row) {
                        return $row->customer->mobile_no ?? '';
                    })
                    ->addColumn('scheme', function ($row) {
                        return $row->product->name ?? '';
                    })
                    ->rawColumns(['action', 'is_approved', 'loan_status', 'is_cash_issue'])
                    ->make(true);
            }
            return view('pawning::report.portfolio_report');
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function follow_ups(Request $request)
    {
        try {
            if ($request->ajax()) {
                $query = PawningLoan::with('customer', 'period_name', 'transactions')
                    ->whereNotIn('loan_status', [0, 2, 5])
                    ->latest('id')
                    ->when($request->filled('from'), function ($query) use ($request) {
                        $query->whereDate('created_at', '>=', $request->from);
                    })
                    ->when($request->filled('to'), function ($query) use ($request) {
                        $query->whereDate('created_at', '<=', $request->to);
                    })
                    ->when($request->filled('loan_code'), function ($query) use ($request) {
                        $query->where('code', $request->loan_code);
                    })
                    ->when($request->filled('nic'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('nic', $request->nic);
                        });
                    })
                    ->when($request->filled('customer_code'), function ($query) use ($request) {
                        $query->whereHas('customer', function ($query) use ($request) {
                            $query->where('code', $request->customer_code);
                        });
                    });
                return DataTables::of($query)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })

                    ->addColumn('period', function ($row) {
                        return $row->period_name->period ?? '';
                    })
                    ->addColumn('date', function ($row) {
                        return $row->created_at ?? '';
                    })
                    ->addColumn('cus_code', function ($row) {
                        return $row->customer->code ?? '';
                    })
                    ->addColumn('name_with_initial', function ($row) {
                        return $row->customer->name_with_initial ?? '';
                    })
                    ->addColumn('nic', function ($row) {
                        return $row->customer->nic ?? '';
                    })
                    ->addColumn('address', function ($row) {
                        return $row->customer->permanent_address;
                    })
                    ->addColumn('contact', function ($row) {
                        return $row->customer->mobile_no ?? '';
                    })
                    ->addColumn('day_count', function ($row) {
                        return $row->day_count ?? '';
                    })
                    ->addColumn('total_gross_weight', function ($row) {
                        return $row->total_gross_weight ?? '';
                    })
                    ->addColumn('total_net_weight', function ($row) {
                        return $row->total_net_weight ?? '';
                    })
                    ->addColumn('intrest', function ($row) {
                        return number_format($this->InterestAmount($row) ?? 0, 2);
                    })
                    ->addColumn('interest_paid', function ($row) {

                        return number_format($row->total_interest_amount ?? 0, 2);
                    })
                    ->addColumn('over_due', function ($row) {
                        return number_format($this->over_due_amount($row) ?? 0, 2);
                    })
                    ->addColumn('over_due_paid', function ($row) {
                        return number_format($row->total_od_amount ?? 0, 2);
                    })

                    ->addColumn('other_charge', function ($row) {
                        // return number_format($this->pawning_loan_charges($row->id)['other_charges'], 2);
                        return 0;
                    })
                    ->addColumn('other_charge_paid', function ($row) {
                        // return number_format($row->total_other_charge ?? 0, 2);
                        return 0;
                    })
                    ->addColumn('latter_charge', function ($row) {
                        return 0;
                        // return number_format($this->pawning_loan_charges($row->id)['latter_charges'] ?? 0, 2);
                    })
                    ->addColumn('latter_charge_paid', function ($row) {
                        return 0;
                        // return number_format($row->total_latter_charge ?? 0, 2);
                    })
                    ->addColumn('total_amount', function ($row) {
                        //    $total_plus= $row->loan_amount + $this->InterestAmount($row) + $this->pawning_loan_charges($row->id)['total_charges']+$this->over_due_amount($row);
                        //    $total_minus=$row->total_interest_amount??0;
                        //     return number_format( $total_plus, 2);
                        return 0;
                    })
                    ->addColumn('loan_status', function ($row) {
                        $loan_status = '<span class="badge bg-warning">Pending</span>';
                        if ($row->loan_status == 1) {
                            $loan_status = '<span class="badge bg-primary">Active</span>';
                        }
                        if ($row->loan_status == 2) {
                            $loan_status = '<span class="badge bg-danger">Canceled</span>';
                        }
                        if ($row->loan_status == 3) {
                            $loan_status = '<span class="badge bg-warning">Matured</span>';
                        }
                        if ($row->loan_status == 4) {
                            $loan_status = '<span class="badge bg-secondary">Settled</span>';
                        }
                        if ($row->loan_status == 5) {
                            $loan_status = '<span class="badge bg-danger">Rejected</span>';
                        }
                        if ($row->loan_status == 6) {
                            $loan_status = '<span class="badge bg-warning">Pending Cancel</span>';
                        }
                        return $loan_status;
                    })
                    ->addColumn('action', function ($row) {
                        $buttons = '';
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#remarkModel" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($row->id) . '\'>Follow up</button>';
                        return $buttons;
                    })
                    ->rawColumns(['is_approved', 'loan_status', 'is_cash_issue', 'action'])
                    ->make(true);
            }
            return view('pawning::report.follow_up_report');
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function follow_up_save(LoanApprovalRequest $request)
    {
        try {
            $input = $request->all();
            $input['date'] = now();
            $input['remark'] = $request->comment;
            $input['user_id'] = auth()->user()->id;
            $follow_up = PawningFollowUp::create($input);
            if ($follow_up) {
                return response()->json(['message' => 'success', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function search_follow_up_details(Request $request)
    {
        try {
            $data = PawningFollowUp::with('user', 'loan')->where('loan_id', $request->loan_id)->get();
            return response()->json([
                'data' => $data
            ]);
        } catch (\Throwable $th) {
            dd($th);
            //throw $th;
        }
    }
    public function customer_list()
    {
        try {
            //code...
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
    public function credit_debit_note()
    {
        try {
            return view('pawning::report.credit_debit_note');
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
