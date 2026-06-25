<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\CommonCRUDTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\BankBranchRequest;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankBranch;
use Yajra\DataTables\DataTables;

class BankBranchController extends Controller
{
    use CommonCRUDTrait;

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-finance-bank_branch-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-finance-bank_branch-view|admin-finance-bank_branch-update|admin-finance-bank_branch-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-finance-bank_branch-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-finance-bank_branch-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = BankBranch::with('bank');
                return DataTables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('admin-finance-bank_branch-view')) {
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show btnView m-1" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if (auth()->user()->can('admin-finance-bank_branch-update')) {
                            $buttons .= ' <button class="btn btn-warning btn-sm btn-edit btnEdit" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-2-fill"></i></button>';
                        }
                        if (auth()->user()->can('admin-finance-bank_branch-delete')) {
                            $buttons .= '<button class="btn btn-danger btn-sm btn-delete m-1" onclick="handleDelete(\'' . route('admin.bank_branch.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $banks = Bank::all();
            return view('admin::bank_branches', compact('banks'));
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
    public function store(BankBranchRequest $request)
    {
        DB::beginTransaction();
        try {
            $bankName = ['bank_branch_name'];
            $input = $this->capitalizeFields($request->all(),$bankName);
            $bank = $this->commonCreate($input,BankBranch::class);
            DB::commit();
            return response()->json(['message' => 'Bank Branch Created Successfully !', 'status' => true]);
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
    public function update(BankBranchRequest $request, $id)
    {
        try {
            $bankName = ['bank_branch_name'];
            $input = $this->capitalizeFields($request->all(),$bankName);
            $bank = $this->commonUpdate($id,$input,BankBranch::class);
            if ($bank) {
                return response()->json(['message' => 'Bank Branch Updated Successfully !', 'status' => true], 200);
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
            $bank = BankBranch::find($id);
            $bank->delete();
            if ($bank) {
                return response()->json(['message' => 'successfully deleted', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
