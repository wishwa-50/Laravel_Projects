<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\BankAccountRequest;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\BankAccountHasProducts;
use Modules\Admin\app\Models\BankBranch;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\MainProducts;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Yajra\DataTables\DataTables;

class BankAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            // dd($data =  BankAccount::with('bank','bankBranch','products.main_products')->latest('id')->get());
            if ($request->ajax()) {
                $data =  BankAccount::with('bank_for_search', 'bankBranch', 'products.main_products', 'gl_account', 'branch')->latest('id');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('visible_product', function ($data) {
                        $visible_product = '';
                        foreach ($data->products as $product) {
                            $visible_product .= ' <span class="badge bg-success m-1"> ' . $product->main_products->main_product . '</span>';
                        }
                        return $visible_product;
                    })
                    ->addColumn('bankBranch', function ($data) {
                        return $data->bankBranch->bank_branch_name;
                    })
                    ->addColumn('bank_name', function ($data) {
                        if ($data->bank_for_search) {
                            return $data->bank_for_search->bank_name;
                        }
                    })
                    ->addColumn('gl_account', function ($data) {
                        return $data->gl_account ? $data->gl_account->name : '';
                    })
                    ->addColumn('branch', function ($data) {
                        return $data->branch ? $data->branch->name : '';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        // if (auth()->user()->can('create-user')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        // }
                        // if (auth()->user()->can('edit-user')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                        // }
                        // if (auth()->user()->can('delete-user')) {
                        $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('admin.bank_accounts.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                        // }
                        return $buttons;
                    })
                    ->rawColumns(['action', 'visible_product','bank_name'])
                    ->make(true);

            }
            $banks = Bank::all();
            $products = MainProducts::where('status','active')->get();
            $bank_branches = BankBranch::all();
            $branches = Branch::all();
            $gls = FinanceChartOfAccount::where('is_cash_bank', true)->get();
            return view('admin::bank_accounts', compact('banks', 'products', 'bank_branches', 'gls', 'branches'));
        } catch (\Throwable $th) {
            dd($th);
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BankAccountRequest $request)
    {
        DB::beginTransaction();
        try {
            $bankAcc = BankAccount::create($request->all());
            foreach ($request->visible_product as $key => $product) {
                $accHasProd = new BankAccountHasProducts();
                $accHasProd->bank_account_id = $bankAcc->id;
                $accHasProd->main_product_id = $product;
                $accHasProd->save();
            }
            DB::commit();
            return response()->json(['message' => 'success', 'status' => true]);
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
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('admin::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BankAccountRequest $request, $id)
    {
        try {
            $bank = BankAccount::find($id);
            $bank->update($request->all());
            $bank->products()->delete();
            foreach ($request->visible_product as $key => $product) {
                $accHasProd = new BankAccountHasProducts();
                $accHasProd->bank_account_id =  $bank->id;
                $accHasProd->main_product_id = $product;
                $accHasProd->save();
            }
            if ($bank) {
                return response()->json(['message' => 'successfully updated', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $bank = BankAccount::find($id);
            $bank->delete();
            $bank->products()->delete();
            if ($bank) {
                return response()->json(['message' => 'successfully deleted', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getBankBranchesByBank($id)
    {
        return Bank::with('bank_branches')->findOrFail($id);
    }

    public function getActiveBankBranchesByBank($id)
    {
        return Bank::with(['bank_branches' => function ($query) {
                $query->whereHas('accounts');
            }])
            ->findOrFail($id);

    }

    public function getBankBranchCodeByBankBranch($id)
    {
        return BankBranch::with('accounts')->findOrFail($id);
    }

    public function getBankAccountsByBank($id)
    {
        return BankAccount::where([['bank', $id], ['branch_id', Auth::user()->branch_id]])->get();
    }

    public function getBankAccountsByBankBranch($id)
    {
        return BankAccount::where([['bank_branch', $id]])->get();
    }

    public function getBankBalance($id)
    {
        $bankAccount = BankAccount::with('gl_account.glTransaction')->find($id);
        $approvedGlAmount = 0;

        $approvedDrGlAmount = FinanceGlTransaction::where([['gl_id', $bankAccount->gl_id], ['transaction_type', 'DR'], ['status', 1]])->sum('transaction_amount');
        $approvedCrGlAmount = FinanceGlTransaction::where([['gl_id', $bankAccount->gl_id], ['transaction_type', 'CR'], ['status', 1]])->sum('transaction_amount');
        $approvedGlAmount = $approvedDrGlAmount - $approvedCrGlAmount;

        return $approvedGlAmount;
    }

    public function getGlAccount($id)
    {
        return BankAccount::findOrFail($id)->gl_account;
    }
    public function getBankBalanceToDate(Request $request)
    {
        $gl_id = BankAccount::findOrFail($request->id)->gl_id;
        $dr_amount = FinanceGlTransaction::where([['gl_id', $gl_id], ['transaction_date', '<=', $request->to_date], ['transaction_type', 'DR']])
            ->where(function($q) {
                $q->where('status', 1);
            })->sum('transaction_amount');

        $cr_amount = FinanceGlTransaction::where([['gl_id', $gl_id], ['transaction_date', '<=', $request->to_date], ['transaction_type', 'CR']])
            ->where(function ($q) {
                $q->where('status', 1);
            })->sum('transaction_amount');
        $gl_amount = $dr_amount - $cr_amount;

        return response()->json(['gl_amount' => $gl_amount, 'status' => true], 200);

    }

    public function getBankAccountsByBank2($id)
    {
        return BankAccount::where([['bank', $id]])->get();
    }
}
