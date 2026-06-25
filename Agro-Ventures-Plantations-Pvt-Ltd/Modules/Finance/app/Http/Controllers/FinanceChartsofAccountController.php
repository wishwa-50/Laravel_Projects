<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Http\Requests\ChartOfAccountsRequest;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceMainCategory;
use Modules\Finance\app\Models\FinancePettyCash;
use Modules\Finance\app\Models\FinanceSubCategory;
use stdClass;
use Yajra\DataTables\DataTables;

class FinanceChartsofAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-chart_of_account-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-chart_of_account-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-chart_of_account-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-chart_of_account-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data =FinanceChartOfAccount::with('main_category', 'category', 'sub_category','sub_category')->whereHas('main_category', function ($query) {
                    $query->whereNot('main_category_type_id', 3);
                });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('main_category', function($data) {
                        return $data->main_category ? $data->main_category->name : '';
                    })
                    ->addColumn('sub_category', function($data) {
                        return $data->sub_category ? $data->sub_category->name : '';
                    })
                    ->addColumn('category', function($data) {
                        return $data->category ? $data->category->name : '';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-chart_of_account-view')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if (auth()->user()->can('finance-finance-chart_of_account-edit')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                        }
                        if (auth()->user()->can('finance-finance-chart_of_account-delete')) {
                        $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.chart_of_account.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }

            $main_categorys = FinanceMainCategory::all();
            $sub_categories = FinanceSubCategory::all();
            return view('finance::chart_of_account',compact('main_categorys', 'sub_categories'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('finance::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ChartOfAccountsRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $chartofaccount = new FinanceChartOfAccount();
            $chartofaccount->main_category_id = $request->main_category;
            $chartofaccount->sub_category_id = $request->sub_category;
            $chartofaccount->category_id = $request->category;
            $chartofaccount->gl_code = $request->account_code;
            $chartofaccount->name = $request->account_name;
            $chartofaccount->is_cash_bank = $request->cash_bank;
            $chartofaccount->show_to_branch = $request->show_to_branch ?? 0;
            $chartofaccount->save();
            DB::commit();
            return response()->json(['message' => 'Successfully Created Chart of Accounts', 'status' => true]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('finance::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('finance::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ChartOfAccountsRequest $request, $id): \Illuminate\Http\JsonResponse
    {

        DB::beginTransaction();
        try {
            $chartofaccount = FinanceChartOfAccount::find($id);
            $chartofaccount->update([
                'main_category_id' => $request->main_category,
                'sub_category_id' => $request->sub_category,
                'category_id' => $request->category,
                'gl_code' => $request->account_code,
                'name' => $request->account_name,
                'is_cash_bank' => $request->cash_bank,
                'show_to_branch' => $request->show_to_branch ?? 0,
            ]);
            DB::commit();
            return response()->json(['message' => 'Successfully Updated', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $chartofaccount = FinanceChartOfAccount::find($id);
            $chartofaccount->delete();
            if ($chartofaccount) {
                return response()->json(['message' => 'successfully deleted', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_gl_accounts(Request $request) {
        try {
            $gl_accounts = FinanceChartOfAccount::where('category_id', $request->category_id)->get();
            return response()->json($gl_accounts);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);

        }
    }

    public function get_gl_accounts_by_main_category(Request $request) {
        try {
            $gl_accounts = FinanceChartOfAccount::whereHas('sub_category', function($q) use($request) {
                $q->where('main_category_id', $request->main_category_id);
            })
            ->get();
            return response()->json($gl_accounts);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_gl_accounts_by_sub_category(Request $request) {
        try {
            $gl_accounts = FinanceChartOfAccount::where('sub_category_id', $request->sub_category_id)->get();
            return response()->json($gl_accounts);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getGlAmount($id) {
        try {
            $branch_id = Auth::user()->branch_id;
            $gl_transactions = FinanceGlTransaction::where('gl_id', $id)
                ->where(function ($query) {
                    $query->where(function ($query) {
                        $query->where('transaction_category', 'CDN')
                            ->orWhere('transaction_category', 'JET')
                            ->where('status', 1); 
                    })->orWhere(function ($query) {
                        $query->whereNotIn('transaction_category', ['CDN', 'JET'])
                            ->where(function ($query) {
                                $query->where('status', 1)
                                    ->orWhereNull('status');
                            });
                    });
                });
            $gl_transactions->where('branch_id', $branch_id);

            $cr_amount = (clone $gl_transactions)->where('transaction_type', 'CR')->sum('transaction_amount');
            $dr_amount = (clone $gl_transactions)->where('transaction_type', 'DR')->sum('transaction_amount');
            
            $amount = $dr_amount - $cr_amount;

            $dataObject = new stdClass;
            $dataObject->amount = $amount;
            $dataObject->amount_text = number_format($amount,2);
            return response()->json($dataObject);

        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getGlCode($id) {
        try {
            $glCode = FinanceChartOfAccount::glCode($id);
            return response()->json($glCode);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getPettyCashAccount($id) {
        try {
            $petty_cash_account_id = Branch::find($id)->petty_cash_account;
            $petty_cash_account = FinanceChartOfAccount::find($petty_cash_account_id);
            return response()->json($petty_cash_account);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getCashBankGlAccounts()
    {
        try {
            return FinanceChartOfAccount::where('is_cash_bank', true)->get();
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
