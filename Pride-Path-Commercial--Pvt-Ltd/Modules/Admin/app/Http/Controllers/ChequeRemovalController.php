<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\ChequeBookRegistry;
use Yajra\DataTables\DataTables;

class ChequeRemovalController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-cheque_reactive-cheque_reactive-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-cheque_reactive-cheque_reactive-view|admin-cheque_reactive-cheque_reactive-create', ['only' => ['index', 'show']]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data =  ChequeBookRegistry::with('bank', 'bankBranch', 'account')->where('status', 0);
                return DataTables::of($data)
                   ->addIndexColumn()
                    ->addColumn('id', function () {
                        static $id=1;
                        return $id++;
                    })
                    ->addColumn('bankBranch', function ($data) {
                        return $data->bankBranch->bank_branch_name;
                    })
                    ->addColumn('status', function ($data) {
                        $status = "Cancelled";
                        return '<span class="badge bg-danger m-1">' . $status . '</span>';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('admin-cheque_reactive-cheque_reactive-create')) {
                            $buttons .= ' <button data-bs-toggle="modal" data-bs-target="#ChequeApprovedModal" class="btn btn-primary btn-sm btn-approved my-1" data-id=\'' . json_encode($data->id) . '\'>Re-Active</button> ';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action','status'])
                    ->make(true);
            }
            return view('admin::cheque_reactive');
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
    public function store(Request $request)

    {
        try {
            $chequeBook = ChequeBookRegistry::find( $request->id);
            $chequeBook->status=1;
            $chequeBook->reactive_comment=$request->comment;
            $chequeBook->reactive_user=auth()->user()->id;
            $chequeBook->update();
            if ($chequeBook) {
                return response()->json(['message' => 'successfully updated', 'status' => true], 200);
            } else {
                return response()->json(['message' => 'server error', 'status' => false], 500);
            }
        } catch (\Throwable $th) {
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
