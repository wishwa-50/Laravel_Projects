<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Http\Requests\FinanceBranchToBranchGlAccountRequest;
use Modules\Finance\app\Models\FinanceBranchToBranchGlAccount;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Yajra\DataTables\DataTables;

class FinanceBranchToBranchGlAccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-branch_to_branch_gl_account-view', ['only' => ['index', 'show']]);
        $this->middleware('permission:finance-finance-branch_to_branch_gl_account-create', ['only' => ['store']]);
        $this->middleware('permission:finance-finance-branch_to_branch_gl_account-edit', ['only' => ['update']]);
        $this->middleware('permission:finance-finance-branch_to_branch_gl_account-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data =FinanceBranchToBranchGlAccount::with('from_branch', 'to_branch', 'gl_account', 'created_user');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('from_branch', function($data) {
                        return $data->from_branch->name ?? '';
                    })
                    ->addColumn('to_branch', function($data) {
                        return $data->to_branch->name ?? '';
                    })
                    ->addColumn('gl_account', function($data) {
                        return $data->gl_account->name ?? '';
                    })
                    ->addColumn('created_by', function($data) {
                        return $data->created_user->name ?? '';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('finance-finance-branch_to_branch_gl_account-view')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-info btn-sm btn-show" data-data=\'' . json_encode($data) . '\'><i class="ri-eye-fill"></i></button>';
                        }
                        if (auth()->user()->can('finance-finance-branch_to_branch_gl_account-edit')) {
                        $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data=\'' . json_encode($data) . '\'><i class="ri-edit-2-fill"></i></button> ';
                        }
                        if (auth()->user()->can('finance-finance-branch_to_branch_gl_account-delete')) {
                        $buttons .= '<button class="btn btn-danger btn-sm btn-delete" onclick="handleDelete(\'' . route('finance.category.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri-delete-bin-5-fill"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }

            $branches = Branch::all();
            $gls = FinanceChartOfAccount::doesntHave('branchToBranchGlAccount')->get();
            return view('finance::branch_to_branch_gl_account', compact('branches', 'gls'));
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
    public function store(FinanceBranchToBranchGlAccountRequest $request): \Illuminate\Http\JsonResponse
    {
        DB::beginTransaction();
        try {
            $from_branch_id = $request->from_branch_id;
            $gl_id = false;
            foreach ($request->gl_id as $key => $gl_id) {
                if ($gl_id) {
                    $branch_to_branch_gl_account = new FinanceBranchToBranchGlAccount;
                    $branch_to_branch_gl_account->from_branch_id = $from_branch_id;
                    $branch_to_branch_gl_account->to_branch_id = $request->to_branch_id[$key];
                    $branch_to_branch_gl_account->gl_id = $gl_id;
                    $branch_to_branch_gl_account->created_by = Auth::user()->id;
                    $branch_to_branch_gl_account->save();
                    $gl_id = true;
                }
            }
            if (!$gl_id) {
                return response()->json(['message' => 'Select Atleast One Gl Account', 'status' => false], 500);
            }
            DB::commit();
            return response()->json(['message' => 'Successfully Assigned Branch to Branch GL Account', 'status' => true]);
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
