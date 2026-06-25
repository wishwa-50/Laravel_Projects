<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Http\Requests\ChequeBookRegistryRequest;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\BankBranch;
use Modules\Admin\app\Models\ChequeBookRegistry;
use Yajra\DataTables\DataTables;

class ChequeBookRegistryController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-finance-cheque_book_register-create|', ['only' => ['create', 'store','get_start_cheque_no']]);
        $this->middleware('permission:admin-finance-cheque_book_register-view|admin-finance-cheque_book_register-update|admin-finance-cheque_book_register-delete|admin-finance-cheque_book_register-cancel', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-finance-cheque_book_register-update', ['only' => ['edit', 'update','get_start_cheque_no']]);
        $this->middleware('permission:admin-finance-cheque_book_register-delete', ['only' => ['destroy']]);
        $this->middleware('permission:admin-finance-cheque_book_register-cancel', ['only' => ['cheque_cancel']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = ChequeBookRegistry::with('bank', 'bankBranch', 'account')->where('status', 1);
                return DataTables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('bankBranch', function ($data) {
                        return $data->bankBranch->bank_branch_name;
                    })
                    ->addColumn('id', function ($row) {
                        static $id = 0;
                        return ++$id;
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        // if (auth()->user()->can('admin-finance-cheque_book_register-view')) {
                        // $buttons .= '<button class="btn btn-info btn-sm btn-show custom-show-class m-1" title="Show" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        // }
                        if (auth()->user()->can('admin-finance-cheque_book_register-cancel')) {
//                        $buttons .= '<button  class="btn btn-warning btn-sm btn-edit custom-edit-class m-1" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-2-fill"></i></button>';
                        $buttons .= '<button data-bs-toggle="modal" title="Cancel" data-bs-target="#ChequeCancelModal m-1" class="btn btn-danger btn-sm btn-cancel my-1 custom-cancel-class" data-id=\'' . json_encode($data->id) . '\'><i class="ri ri-close-fill"></i></button>';
                        }

//                        if (auth()->user()->can('delete-user')) {
//                        $buttons .= '<button class="btn btn-danger btn-sm btn-delete custom-delete-class m-1" onclick="handleDelete(\'' . route('admin.cheque_book_register.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
//                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $banks = Bank::all();
            return view('admin::cheque_book_registry', compact('banks'));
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
    public function store(ChequeBookRegistryRequest $request)
    {
        DB::beginTransaction();
        try {
            if ($request->no_of_cheques !== null) {
                for ($i = 1; $i <= $request->no_of_cheques; $i++) {
                    $chequeBooks = new ChequeBookRegistry();
                    $chequeBooks->bank_id = $request->bank_id;
                    $chequeBooks->bank_branch_id = $request->bank_branch_id;
                    $chequeBooks->account_id = $request->account_id;
                    $chequeBooks->cheque_no = $request->start_cheque_no++;
                    $chequeBooks->created_by = auth()->user()->id;
                    $chequeBooks->save();
                }
                DB::commit();
                return response()->json(['message' => 'Cheque Book Registry Created Successfully !', 'status' => true]);
            }
            DB::rollBack();
            return response()->json(['message' => 'Cheque Book Registry Created Successfully !', 'status' => false], 500);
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
    public function update(ChequeBookRegistryRequest $request, $id)
    {
        try {
            $chequeBook = ChequeBookRegistry::find($id);
            $input = $request->all();
            $input['cheque_no'] = $request->start_cheque_no;
            $chequeBook->update($input);
            if ($chequeBook) {
                return response()->json(['message' => ' Cheque Book Registry Updated Successfully !', 'status' => true], 200);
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
            $chequeBook = ChequeBookRegistry::find($id);
            $chequeBook->delete();
            if ($chequeBook) {
                return response()->json(['message' => 'successfully deleted', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function cheque_cancel(Request $request)
    {
        try {
            $chequeBook = ChequeBookRegistry::find($request->id);
            $chequeBook->status = 0;
            $chequeBook->cancel_comment = $request->comment;
            $chequeBook->cancel_user = auth()->user()->id;
            $chequeBook->update();
            if ($chequeBook) {
                return response()->json(['message' => 'Cheque Book Registry Canceled Successfully !', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function get_start_cheque_no(Request $request)
    {
        $countOfCheques = ChequeBookRegistry::with('account')->whereHas('account', function ($query) use ($request) {
            $query->where('id', $request->accNo);
        })->count();

        return $countOfCheques;
    }

    public function get_cheque_no($bank_account_id)
    {
        $chequeBook = ChequeBookRegistry::where('account_id', $bank_account_id)->where('status', 1)->get();
        return $chequeBook;
    }
}
