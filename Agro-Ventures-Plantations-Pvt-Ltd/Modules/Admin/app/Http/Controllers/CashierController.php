<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\CashierAssignRequest;
use Modules\Admin\app\Http\Requests\CashierRequest;
use Modules\Admin\app\Http\Requests\CashierTransactionRequest;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Cashier;
use Modules\Admin\app\Models\CashierHasUser;
use Modules\Admin\app\Models\CashierTransaction;
use Modules\Admin\app\Models\CashRegister;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Yajra\DataTables\Facades\DataTables;

class CashierController extends Controller
{
    use FinanceGlTransactionTrait;
    /**
     * Display a listing of the resource.
     */

    public function __construct()
    {

        $this->middleware('auth');
        $this->middleware('permission:admin-common-cashiers-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-common-cashiers-view|admin-common-cashiers-update|admin-common-cashiers-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-common-cashiers-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-common-cashiers-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = Cashier::with('user', 'branch', 'users')->latest();
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        // if (auth()->user()->can('admin-common-cashiers-edit')) {
                            // $buttons .= '<button class="btn btn-sm btn-info btnView" id="btnView" data-data=\'' . json_encode($data) . '\'>';
                            // $buttons .= '<i class="ri ri-newspaper-fill"></i></button> ';

                        //     $buttons .= '<button class="btn btn-sm btn-warning btnEdit" id="btnEdit" data-data=\'' . json_encode($data) . '\'>';
                        //     $buttons .= '<i class="ri-edit-2-line"></i></button> ';
                        // }

                        if (auth()->user()->can('admin-common-cashiers-view')) {
                            $buttons .= '<button class="btn btn-sm btn-info btnView" id="btnView" data-data=\'' . json_encode($data) . '\'>';
                            $buttons .= '<i class="ri ri-newspaper-fill"></i></button> ';
                        }
                        if (auth()->user()->can('admin-common-cashiers-edit')) {
                            $buttons .= '<button class="btn btn-sm btn-warning btnEdit" id="btnEdit" data-data=\'' . json_encode($data) . '\'>';
                            $buttons .= '<i class="ri-edit-2-line"></i></button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branches = Branch::all();
            } else {
                $branches = Branch::where('id', $user->branch_id)->get();
            }

            $gls = FinanceChartOfAccount::where('is_cash_bank', 1)->get();
            return view('admin::common.Cashier.index', compact('branches', 'gls'));
        } catch (\Throwable $th) {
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
    public function store(CashierRequest $request)
    {
        try {
            DB::beginTransaction();
            $input = $request->all();
            $input['created_by'] = Auth::user()->id;
            $input['code'] = $this->cashier_code($input['branch_id']);
            $cashier = Cashier::create($input);
            if ($cashier) {
                foreach ($request->user_id as $key => $value) {
                    CashierHasUser::create([
                        'branch_id' => $request->branch_id,
                        'cashier_id' =>  $cashier->id,
                        'user_id' => $value,
                    ]);
                }
            }
            DB::commit();
            return response()->json(['message' => 'Cashier created successfully', 'status' => true], 200);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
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
    public function update(CashierRequest $request, $id)
    {
        try {
            DB::beginTransaction();
            $cashier = Cashier::with('users')->findOrFail($id);
            $ald_users = $cashier->users;
            $input = $request->all();
            $input['updated_by'] = Auth::user()->id;
            $cashier->update($input);
            $cashier->users()->delete();
            if ($cashier) {
                foreach ($request->user_id as $key => $value) {
                    CashierHasUser::create([
                        'branch_id' => $request->branch_id,
                        'cashier_id' => $cashier->id,
                        'user_id' => $value,
                    ]);
                }
            }
            $active_user =  $ald_users->where('status', 'active')->first();
            if ($active_user) {
                $update_user = CashierHasUser::where(['user_id' => $active_user->user_id, 'cashier_id' => $active_user->cashier_id])->update(['status' => 'active']);
            }
            DB::commit();
            return response()->json(['message' => 'Cashier updated successfully', 'status' => true], 200);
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
        //
    }

    public function assign_users(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = Cashier::with('user', 'branch', 'users')->latest();
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('admin-common-cashiers')) {
                            $buttons .= '<button class="btn btn-sm btn-warning btnEdit" id="btnEdit" data-data=\'' . json_encode($data->users) . '\'>';
                            $buttons .= '<i class="ri-edit-2-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $user = Auth::user();
            if ($user->hasRole('super_admin')) {
                $branches = Branch::all();
            } else {
                $branches = Branch::where('id', $user->branch_id)->get();
            }
            return view('admin::common.Cashier.users', compact('branches'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function cashier_code($branche_id,)
    {
        try {
            $branch = Branch::find($branche_id);
            $cashier = Cashier::withTrashed()
                ->where('branch_id', $branche_id)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if ($cashier) {
                $lastReceiptId = (int)str_replace('CH/' . $branch->code . '/', '', $cashier->code);
                $newId = str_pad($lastReceiptId + 1, 4, '0', STR_PAD_LEFT);
            } else {
                $newId = '0001';
            }

            $code = 'CH/' . $branch->code . '/' . $newId;

            // Before inserting, ensure uniqueness
            while (Cashier::where('code', $code)->exists()) {
                $newId = str_pad((int)$newId + 1, 4, '0', STR_PAD_LEFT);
                $code = 'CH/' . $branch->code . '/' . $newId;
            }
            return $code;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getCashierByBranch($id)
    {
        try {
            $cashiers = Cashier::where('branch_id', $id)->get();
            $users = User::where('branch_id', $id)
                ->where(function ($query) {
                    $query->whereHas('roles', function ($q) {
                        $q->where('name', 'super_admin');
                    })->orWhereHas('userDetails.designation', function ($q) {
                        $q->whereIn('code', ['OA','BCO']);
                    });
                })
                ->with('userDetails.designation', 'roles') // Load relationships
                ->get();


            return response()->json(['users' => $users, 'cashiers' => $cashiers], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getCashierCloseBalance($id)
    {
        try {
            $cash_register = CashRegister::where('status', '0')
                ->where('user_id', auth()->user()->id)
                ->where('cashier_id', $id)
                ->latest('id')
                ->first();
            return $cash_register ?? null;
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function cashierTopUp(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = CashierTransaction::with('branch', 'user', 'cashier','account')->latest();
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('cashier', function ($data) {
                        return $data->cashier ? $data->cashier->name . ' (' . $data->cashier->code . ')' : '';
                    })
                    ->addColumn('status', function ($data) {
                        return $data->status == "1" ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">Closed</span>';
                    })
                    ->rawColumns(['status'])
                    ->make(true);
            }
            $branch = Branch::find(Auth::user()->branch_id);
            $accounts = BankAccount::all();
            return view('admin::Cashier.cashierTopUp', ['branch' => $branch, 'accounts' => $accounts]);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getCashierActiveUsers($id)
    {
        try {
            $users = Cashier::with(['users' => function ($query) {
                $query->where('status', 'active')->with('user');
            }])
                ->where('id', $id)
                ->whereHas('users', function ($q) {
                    $q->where('status', 'active');
                })
                ->first();

            if ($users) {
                return response()->json($users, 200);
            } else {
                return response()->json(['message' => "No active cashier found."], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function transaction_store(CashierTransactionRequest $request)
    {
        try {
            $ref_no = FinanceGlTransaction::maxReferenceNo() + 1;
            $cash_register = CashRegister::where('status', '1')
                ->where('user_id', $request->user_id)
                ->where('cashier_id', $request->cashier_id)
                ->latest('id')
                ->first();
            $input = $request->all();
            $input['type']='credit';
            $input['description'] ='top-up';
            $input['cash_register_id'] = $cash_register->id;
            $input['ref_no'] = $ref_no;
            CashierTransaction::Create($input);

            /** Gl Transaction */
            $cashier = Cashier::find($request->cashier_id);
            $dr_gl_id = $cashier->gl_id;
            $bankAccount = BankAccount::find($request->account_id);
            $cr_gl_id = $bankAccount->gl_id;
            $glArray = [
                [
                    'gl_account_id' => $dr_gl_id,
                    'branch_id' => Auth::user()->branch_id,
                    'transaction_type' => 'DR',
                    'amount' => $request->amount,
                ],
                [
                    'gl_account_id' => $cr_gl_id,
                    'branch_id' => $bankAccount->branch_id,
                    'transaction_type' => 'CR',
                    'amount' => $request->amount,
                ],
            ];

            foreach ($glArray as $gl) {
                $gl_transaction = $this->storeGlTransaction(
                    $gl['gl_account_id'],
                    $gl['branch_id'],
                    $ref_no,
                    "Cashier Top Up - ". $cashier->name,
                    $gl['transaction_type'],
                    'CTU',
                    $gl['amount'],
                    ''
                );

                if (!$gl_transaction['success']) {
                    return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
                }

            }
            /* Inter Bank Transaction */
            $from_branch = $bankAccount->branch_id;
            $to_branch = auth()->user()->branch_id;
            $description = "Cashier Top Up - ". $cashier->name;
            if ($from_branch != $to_branch) {
                $from_branch_transaction_type = 'DR';
                $interBranchGlTransaction = $this->interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $ref_no, $description, 'CTUIT', $gl['amount']);

                if (!$interBranchGlTransaction['success']) {
                    return response()->json(['message' => $interBranchGlTransaction['message'], 'status' => false], 500);
                }
            }
            /* ********************** */
            $gl_transaction = $this->approveOrRejectGlTransaction($ref_no, 1);
            if (!$gl_transaction['success']) {
                return response()->json(['message' => $gl_transaction['message'], 'status' => false], 500);
            }
            /** End Gl Transaction */
            return response()->json(['message' => 'Transaction Successful', 'status' => true], 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
