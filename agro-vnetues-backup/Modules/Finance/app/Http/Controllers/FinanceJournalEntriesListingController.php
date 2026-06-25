<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Finance\app\Models\FinanceJournalEntryDetail;
use Yajra\DataTables\DataTables;

class FinanceJournalEntriesListingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:finance-finance-journal_entries_listing-view', ['only' => ['index', 'show']]);
    }
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data =FinanceJournalEntryDetail::with('journal_entry_header', 'branch', 'journal_entry_header.approved_user', 'gl_account')
                    ->whereHas('journal_entry_header', function($q) {
                        $q->where('approve_status', 1);
                    });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function($data) {
                        return $data->branch->name ?? '';
                    })
                    ->addColumn('approved_by', function($data) {
                        return $data->journal_entry_header->approved_by ? $data->journal_entry_header->approved_user->name : '';
                    })
                    ->addColumn('approved_at', function($data) {
                        return $data->journal_entry_header->approved_date ?? '';
                    })
                    ->make(true);
            }
            return view('finance::journal_entries_listing');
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
