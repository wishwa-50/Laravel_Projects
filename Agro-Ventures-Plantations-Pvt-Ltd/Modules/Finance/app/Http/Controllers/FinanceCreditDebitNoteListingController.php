<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Finance\app\Models\FinanceCreditDebitNoteDetail;
use Yajra\DataTables\DataTables;

class FinanceCreditDebitNoteListingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-credit_debit_note_listing-view', ['only' => ['index', 'show']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data =FinanceCreditDebitNoteDetail::with('credit_debit_note_header', 'branch', 'gl_account', 'credit_debit_note_header.approved_user')
                ->whereHas('credit_debit_note_header', function($q) {
                    $q->where('approve_status', 1);
                });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function($data) {
                        return $data->branch->name ?? '';
                    })
                    ->addColumn('approved_by', function($data) {
                        return $data->credit_debit_note_header->approved_by ? $data->credit_debit_note_header->approved_user->name : '';
                    })
                    ->addColumn('approved_at', function($data) {
                        return $data->credit_debit_note_header->approved_date ?? '';
                    })
                    ->make(true);
            }
            return view('finance::credit_debit_note_listing');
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
    public function store(Request $request): RedirectResponse
    {
        //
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
