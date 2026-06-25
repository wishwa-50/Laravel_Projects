<?php

namespace Modules\Pawning\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\ArticleCondition;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\LoanPeriods;
use Modules\Admin\app\Models\PawningCategory;
use Modules\Admin\app\Models\PawningKT;
use Modules\Admin\app\Models\PawningTypes;
use Modules\Customer\app\Models\Customer;
use Modules\Pawning\app\Http\Requests\StoreEnhanceLoanRequest;
use Modules\Pawning\app\Http\Requests\StoreLoanRequest;
use Modules\Pawning\app\Models\LoanArticleHasCondition;
use Modules\Pawning\app\Models\LoanEnhanceRequest;
use Modules\Pawning\app\Models\LoanHasArticle;
use Modules\Pawning\app\Models\PawningLoan;
use Modules\Pawning\app\Models\PawningLoanTransaction;
use Modules\Pawning\app\Models\PawningPayment;
use Modules\Pawning\app\Models\Product;
use Modules\Pawning\app\Models\ProductHasPeriod;
use Modules\Pawning\app\Models\TempLoanRequest;
use Modules\Pawning\app\Models\TempLoanRequestHasConditions;
use Modules\Pawning\app\Traits\LoanCalculation;
use Yajra\DataTables\DataTables;

class LoanController extends Controller
{
    use LoanCalculation;
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:pawning-application-facility-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:pawning-application-facility-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:pawning-application-facility-edit', ['only' => ['update', 'edit']]);
    }

    public function index(Request $request)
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
                    ->latest('id');
                if (!Auth::user()->hasRole('Super Admin')) {
                    $query->where('branch_id', auth()->user()->branch_id);
                }
                $query->when($request->filled('from'), function ($query) use ($request) {
                    $query->whereDate('created_at', '>=', $request->from);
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
                    })
                    ->when($request->status && $request->status !== 'all', function ($query) use ($request) {
                        $status = $request->status;
                        if ($request->status == "pending") {
                            $status = "0";
                        }
                        $query->where('loan_status', $status);
                    })
                    ->when($request->branch_id && $request->branch_id !== 'all', function ($query) use ($request) {
                        $query->where('branch_id', $request->branch_id);
                    });
               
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
                    ->addColumn('interest_amount', function ($row) {

                        $interest_amount=0;
                        foreach ($row->product->periods as $period) {
                            if ($period->period_id == $row->period) {
                                $interest_amount = $period->interest_rate;
                            }
                        }
                        return number_format($interest_amount, 2) ?? "";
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
                    ->addColumn('grand_total', function ($row) {
                        return $row->sum('loan_amount') ?? 0;
                    })
                    ->addColumn('action', function ($row) {
                        $buttons = '';
                        if ($row->loan_status == 1) {
                            if ($row->articles->count() > 1) {
                                if (auth()->user()->can('pawning-application-facility-enhance')) {
                                    $buttons .= '  <a href="' . route('pawning.pawninig_loans.show', $row->id) . '" class="btn btn-primary btn-sm" target="_blank">Enhance</a>   ';
                                }
                            }
                        }

                        if (auth()->user()->can('pawning-application-facility-view')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#loanContentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($row) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if (auth()->user()->can('pawning-application-facility-print')) {
                            if ($row->is_approved == 1 && $row->loan_status == 1) {
                                $buttons .= ' <a href="/pawning/ticket_print/with_layout/' . $row['id'] . '" target="_blank" class="btn btn-success btn-sm my-1">Print</a>';
                                $buttons .= '<a href="/pawning/ticket_print/without_layout/' . $row['id'] . '" target="_blank"> <button class="btn btn-success btn-sm">without_layout</button></a>';
                            }
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'is_approved', 'loan_status', 'is_cash_issue'])
                    ->make(true);
            }
            if (Auth::user()->hasRole('Super Admin')) {
                $branches = Branch::latest('id')->get();
            } else {
                $branches = Branch::latest('id')
                    ->where('id', auth()->user()->branch_id)
                    ->get();
            }
            return view('pawning::loan.index', ['branches' => $branches]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customer = "";
        $product = Product::all();
        $category = PawningCategory::all();
        $types = PawningTypes::all();
        $conditions = ArticleCondition::all();
        $actual_cts = PawningKT::all();
        $densimeter = PawningKT::all();
        return view('pawning::loan.create', [
            'product' => $product,
            'category' => $category,
            'types' => $types,
            'conditions' => $conditions,
            'actual_cts' => $actual_cts,
            'densimeter' => $densimeter,
            'customer' => $customer,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLoanRequest $request)
    {
        try {
            DB::beginTransaction();
            $getTempData = TempLoanRequest::with('customers.branch')->where('customer_id', $request->customer_id)->first();
            if ($getTempData) {
                $currentDateTime = now();
                $formattedDateTime = $currentDateTime->format('Y-m-d H:i:s');
                $product_has_period = ProductHasPeriod::where('product_id', $getTempData->product_id)
                    ->where('period_id', $request->change_period)
                    ->first();
                $loan = PawningLoan::create([
                    'code' => $this->loanCode(auth()->user()->branch_id),
                    'customer_id' => $request->customer_id,
                    'product_id' => $getTempData->product_id,
                    'max_loan_amount' => TempLoanRequest::where('customer_id', $request->customer_id)->sum('max_value'),
                    'loan_amount' => (float)str_replace(',', '', $request->loan_amount),
                    'period' => $request->change_period,
                    'type_id' => $getTempData->type_id,
                    'interest_amount' =>  $product_has_period->interest_rate,
                    'agreed_amount' => (float)str_replace(',', '', $request->loan_amount),
                    'installment_amount' => (float)str_replace(',', '', $request->loan_amount),
                    'capital_balance_amount' => (float)str_replace(',', '', $request->loan_amount),
                    'created_date' => $formattedDateTime,
                    'created_user_id' => auth()->user()->id,
                    'loan_renewal_date' => $currentDateTime->format('Y-m-d'),
                    'branch_id' => auth()->user()->branch_id,
                    'od_rate' => $product_has_period->over_due_rate,
                    'period_value' => LoanPeriods::find($request->change_period)->period,
                ]);
                if ($loan) {
                    $getTempData = TempLoanRequest::where('customer_id', $request->customer_id)->get();
                    foreach ($getTempData as $data) {
                        $loanArticles = LoanHasArticle::create([
                            'loan_id' => $loan->id,
                            'type_id' => $data->type_id,
                            'category_id' => $data->category_id,
                            'sub_category_id' => $data->sub_category_id,
                            'gross_Weight' => $data->gross_Weight,
                            'net_Weight' => $data->net_Weight,
                            'actual_ct_id' => $data->actual_ct_of_gold,
                            'densimeter_ct_id' => $data->densimeter_ct_of_gold,
                            'max_value' => $data->max_value,
                            'created_date' => $formattedDateTime,
                            'created_user_id' => auth()->user()->id,
                            'qty' => $data->qty,
                            'remark' => $data->remarks,
                        ]);
                        $getConditions = TempLoanRequestHasConditions::where('temp_loan_request_id', $data->id)
                            ->where('customer_id', $loan->customer_id)
                            ->get();
                        foreach ($getConditions as $condition) {
                            $articleCondition = LoanArticleHasCondition::create([
                                'loan_id' => $loan->id,
                                'article_id' => $loanArticles->id,
                                'condition_id' => $condition->condition_id,
                            ]);
                            $tempLoanRequest = TempLoanRequestHasConditions::findOrFail($condition->id);
                            $tempLoanRequest->delete();
                        }
                        $tempLoanRequest = TempLoanRequest::findOrFail($data->id);
                        $tempLoanRequest->conditions()->delete();
                        $tempLoanRequest->delete();
                    }
                }
                DB::commit();
                return response()->json(['message' => 'success', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        $customer = Customer::find(PawningLoan::find($id)->customer_id);
        $loan = PawningLoan::find($id);
        $product = Product::all();
        $category = PawningCategory::all();
        $types = PawningTypes::all();
        $conditions = ArticleCondition::all();
        $actual_cts = PawningKT::all();
        $densimeter = PawningKT::all();
        $period = ProductHasPeriod::with('period_name')->where('product_id', $loan->product_id)->get();
        return view('pawning::loan.loan_enhance', [
            'product' => $product,
            'category' => $category,
            'types' => $types,
            'conditions' => $conditions,
            'actual_cts' => $actual_cts,
            'densimeter' => $densimeter,
            'customer' => $customer,
            'loan' => $loan,
            'period' => $period
        ]);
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
    public function update(Request $request, $id)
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

    public function get_customer(Request $request)
    {
        try {
            $customer = "";
            $loans = "";
            if ($request->nic) {
                if (auth()->user()->hasRole('super_admin')) {
                    $customer = Customer::when($request->nic, function ($query) use ($request) {
                        return $query->where('nic', 'like', '%' . $request->nic . '%');
                    })->first();
                } else {
                    $customer = Customer::where('branch_id', auth()->user()->branch_id)
                        ->when($request->nic, function ($query) use ($request) {
                            return $query->where('nic', $request->nic);
                        })->first();
                }
                if ($customer->status == 0) {
                    return response()->json(['message' => 'This customer has been blacklisted ..!', 'status' => false], 422);
                }
                $customer = $customer ? $customer : null;
                $loans = PawningLoan::where('customer_id', $customer->id)
                    ->where('loan_status', 1)->get();
            }
            $loans = $loans ? $loans : null;
            return response()->json(['customer' => $customer, 'loans' => $loans]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function loanCode($branche_id)
    {
        $lastLoan = PawningLoan::latest('id')->first();
        $branch_code = Branch::find($branche_id)->code;
        if ($lastLoan) {
            $newId = str_pad($lastLoan->id + 1, 6, '0', STR_PAD_LEFT);
            $loanCode = 'L/MF/PW/' . $branch_code . '/' . $newId;
        } else {
            $loanCode = 'L/MF/PW/' . $branch_code . '/000001';
        }
        return  $loanCode;
    }

    public function enhance_loan_request(Request $request)
    {
        try {
            $loan = PawningLoan::with('articles.conditions.condition_names', 'articles.category.pawning_type', 'articles.actual_ct', 'articles.densimeter_ct', 'product.periods.period_name')
                ->whereNotIn('loan_status', [4])
                ->find($request->loan_id);
            $get_od_amount = $this->over_due_amount($loan);
            $interestBalance_am = $this->InterestAmount($loan);
            $setEarlySettlementFee = $this->setEarlySettlementFee($loan);
            $total_fees = $get_od_amount + $interestBalance_am + $setEarlySettlementFee;
            $totalpayments = PawningLoanTransaction::where('loan_id', $loan->id)->sum('transaction_amount');
            return response()->json(['laon' => $loan, 'total_payments' => $totalpayments, 'total_fees' => $total_fees]);
        } catch (\Throwable $th) {
            dd($th);
        }
    }

    public function  enhance_article($id)
    {
        try {
            $enhance_article = LoanHasArticle::find($id);
            $enhance_article->article_status = 2;
            $enhance_article->update();
            if ($enhance_article) {
                return response()->json(['message' => 'successfully enhanced', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function enhance_article_reverse($id)
    {
        try {
            $enhance_article = LoanHasArticle::find($id);
            $enhance_article->article_status = 0;
            $enhance_article->update();
            if ($enhance_article) {
                return response()->json(['message' => 'successfully enhanced', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
    public function enhance_change_period(Request $request)
    {
        DB::beginTransaction();
        try {
            $actual_ct_of_gold_val = 0;
            $max_loan_value = 0;
            $product_advance_amount = 0;
            $product = ProductHasPeriod::where('product_id', $request->product_id)
                ->where('period_id', $request->change_period_id)
                ->first();
            if ($product) {
                $product_advance_amount = $product->advance_amount;
            }
            $loan_articles = LoanHasArticle::with('actual_ct', 'densimeter_ct')->where('loan_id', $request->loan_id)->get();
            foreach ($loan_articles as $article) {
                if ($article->article_status == 0) {
                    $actual_ct_of_gold_val = $article->actual_ct->name;
                    $max_loan_value = ($product_advance_amount / 22) * $actual_ct_of_gold_val / 8 * $article->net_Weight;
                    $enhanceRequest = LoanHasArticle::find($article->id);
                    $enhanceRequest->max_value = $max_loan_value;
                    $enhanceRequest->update();
                }
            }
            $saveRequest = LoanEnhanceRequest::create([
                'loan_id' => $request->loan_id,
                'product_id' => $request->product_id,
                'period_id' => $request->change_period_id,
            ]);
            DB::commit();
            return response()->json(['status' => true], 200);
        } catch (\Throwable $th) {
            DB::rollback();
            dd($th);
        }
    }

    public function enhance_store(StoreEnhanceLoanRequest $request)
    {
        DB::beginTransaction();
        try {
            if ($request->total_loan_max_amount <= $request->loan_balance_amount) {
                return response()->json(['message' => 'Your Payment balance amount should be less than or equal total max amount..!', 'status' => false], 500);
            }
            $input = [];
            $get_od_amount = $this->over_due_amount(PawningLoan::where('id', $request->loan_id)->first());
            $interestBalance_am = $this->InterestAmount(PawningLoan::where('id', $request->loan_id)->first());
            $setEarlySettlementFee = $this->setEarlySettlementFee(PawningLoan::where('id', $request->loan_id)->first());
            $paymentAmount = $request->enhance_amount;
            $input['loan_id'] = $request->loan_id;
            $input['payment_amount'] = $paymentAmount;
            $input['transaction_amount'] = 1;
            $input['payment_status'] = 1;
            $input['created_date'] = now();
            $input['created_user_id'] = auth()->user()->id;
            $input['remark'] = $request->remark;
            $paid_capital = $paymentAmount - ($get_od_amount + $interestBalance_am + $setEarlySettlementFee);
            $payment = PawningPayment::create($input);
            if ($payment) {
                $input['transaction_amount'] = $paymentAmount;
                $input['capital_amount'] = $paid_capital;
                $input['interest_amount'] = $interestBalance_am;
                $input['od_amount'] = $get_od_amount;
                $input['receipt_no'] = $payment->id;
                $input['transaction_type'] = 'MI';
                $input['transaction_status'] = 1;
                $input['early_settlement_fee'] = $setEarlySettlementFee;
                $input['receipt_status'] = 'Enhancement';
                $paymentTransaction = PawningLoanTransaction::create($input);
                if ($paymentTransaction) {
                    $loan = PawningLoan::find($request->loan_id);
                    $loan->current_loan_amount = 0;
                    $loan->loan_status = 4;
                    $loan->settled_date = now();
                    $loan->update();
                }
                if ($loan) {
                    $getLoan = PawningLoan::where('id', $request->loan_id)->first();
                    $currentDateTime = now();
                    $formattedDateTime = $currentDateTime->format('Y-m-d H:i:s');
                    $loan_amount = $request->loan_amount - ($request->enhance_amount) + ($get_od_amount + $interestBalance_am + $setEarlySettlementFee);
                    $loan = PawningLoan::create([
                        'code' => $this->loanCode(auth()->user()->branch_id),
                        'customer_id' => $request->customer_id,
                        'product_id' => $getLoan->product_id,
                        'max_loan_amount' => $request->total_loan_max_amount,
                        'loan_amount' => (float)str_replace(',', '', $loan_amount),
                        'period' =>  $request->change_period,
                        'type_id' => $getLoan->type_id,
                        'interest_amount' => $getLoan->interest_amount,
                        'agreed_amount' => (float)str_replace(',', '', $loan_amount),
                        'installment_amount' => (float)str_replace(',', '', $loan_amount),
                        'capital_balance_amount' => (float)str_replace(',', '', $loan_amount),
                        'created_date' => $formattedDateTime,
                        'created_user_id' => auth()->user()->id,
                        'loan_renewal_date' => $currentDateTime->format('Y-m-d'),
                        'branch_id' => auth()->user()->branch_id,
                    ]);

                    foreach ($getLoan->articles as $article) {
                        if ($article->article_status == 0) {
                            $loanArticles = LoanHasArticle::create([
                                'loan_id' => $loan->id,
                                'type_id' => $article->type_id,
                                'category_id' => $article->category_id,
                                'sub_category_id' => $article->sub_category_id,
                                'gross_Weight' => $article->gross_Weight,
                                'net_Weight' => $article->net_Weight,
                                'actual_ct_id' => $article->actual_ct_id,
                                'densimeter_ct_id' => $article->densimeter_ct_id,
                                'max_value' => $article->max_value,
                                'created_date' => $formattedDateTime,
                                'created_user_id' => auth()->user()->id,
                                'remark' => $article->remark,
                            ]);

                            foreach ($article->conditions as $condition) {
                                $articleCondition = LoanArticleHasCondition::create([
                                    'loan_id' => $loan->id,
                                    'article_id' => $loanArticles->id,
                                    'condition_id' => $condition->condition_id,
                                ]);
                            }
                        }
                    }
                }
                DB::commit();
                return response()->json(['message' => 'Success!! Receipt No : ' . $payment->id, 'status' => true], 200);
            } else {
                DB::rollback();
                return response()->json(['message' => 'Server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            DB::rollback();
            dd($th);
        }
    }

    public function get_customers_all()
    {
        try {
            if (auth()->user()->hasRole('super_admin')) {
                return Customer::select('full_name', 'nic', 'id')->get();
            } else {
                $data = Customer::select('full_name', 'nic', 'id')
                    ->where('branch_id', auth()->user()->branch_id);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
