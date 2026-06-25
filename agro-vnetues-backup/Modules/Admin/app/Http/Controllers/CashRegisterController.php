<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\CashRegisterRequest;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Admin\app\Models\Cashier;
use Modules\Admin\app\Models\CashierHasUser;
use Modules\Admin\app\Models\CashRegister;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Traits\FinanceGlTransactionTrait;
use Yajra\DataTables\Facades\DataTables;

class CashRegisterController extends Controller
{
    use CommonCRUDTrait, FinanceGlTransactionTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = CashRegister::with('branch', 'user','cashier')->where('user_id', auth()->user()->id)->latest();
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id = 1;
                        return $id++;
                    })
                    ->addColumn('cashier', function ($data) {
                        return $data->cashier?$data->cashier->name.' ('.$data->cashier->code.')':'';
                    })
                    ->addColumn('status', function ($data) {
                        return $data->status == "1" ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-warning" style=" text-transform: capitalize;">Closed</span>';
                    })
                    ->rawColumns(['status'])
                    ->make(true);
            }
            $branch = Branch::find(Auth::user()->branch_id);
            return view('admin::Cashier.cash_register', ['branch' => $branch]);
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
    public function store(CashRegisterRequest $request)
    {
        DB::beginTransaction();
        try {
            $exist_active_user = CashierHasUser::with('cashier')
                ->where('cashier_id', $request->cashier_id)
                ->where('status', 'active') // Check if cashier has an active user
                ->first();
            if ($exist_active_user) {
                return response()->json([
                    'message' => "You are already assigned to Cashier {$exist_active_user->cashier->code}. You cannot create another cash register.",
                    'status' => false
                ], 500);
            }
            $exist_user = CashierHasUser::with('cashier')->where('cashier_id', $request->cashier_id)
                ->where('user_id', Auth::user()->id)
                ->first();
            if ($exist_user) {
                if ($exist_user->status == 'active') {
                    return response()->json([
                        'message' => "You are already assigned to Cashier {$exist_user->cashier->code}. You cannot create another cash register.",
                        'status' => false
                    ], 500);
                }
                $input = $request->all();
                $input['user_id'] = Auth::user()->id;
                $input['branch_id'] = Auth::user()->branch_id;
                $input['status'] = 1;
                $cashRegister = $this->commonCreate($input, CashRegister::class);
                if ($cashRegister) {
                    $user = CashierHasUser::where('cashier_id', $request->cashier_id)
                        ->where('user_id', auth()->user()->id)
                        ->latest('id')
                        ->first();
                    $user->status = 'active';
                    $user->update();
                }
                DB::commit();
                return response()->json(['message' => 'Cash Register Successfully ', 'status' => true]);
            } else {
                return response()->json(['message' => 'You are not authorized to create cash register', 'status' => false], 500);
            }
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
}
