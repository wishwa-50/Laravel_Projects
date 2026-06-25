<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceJournalEntryDetail;
use Yajra\DataTables\DataTables;

class ReportJournalEntryDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $csvExportService;

    public function __construct(CsvExportService $csvExportService)
    {
        $this->csvExportService = $csvExportService;
    }

    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceJournalEntryDetail::with('journal_entry_header', 'branch', 'journal_entry_header.created_user', 'gl_account')
                    ->when($request->branch_id, function ($q) use ($request) {
                        $q->whereHas('journal_entry_header', function ($q) use ($request) {
                            $q->where('branch_id', $request->branch_id);
                        });
                    })
                    ->when($request->gl_id, function ($q) use ($request) {
                        $q->where('gl_id', $request->gl_id);
                    });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('description', function ($data) {
                        return $data->journal_entry_header->description;
                    })
                    ->addColumn('branch', function ($data) {
                        return $data->branch->name ?? '';
                    })
                    ->make(true);
            }
            $branches = Branch::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            return view('finance::report_journal_entry_details', compact('branches', 'gls'));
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

    public function exportCsvAll(Request $request)
    {
        $journalEntryDetails = FinanceJournalEntryDetail::with('journal_entry_header', 'branch', 'journal_entry_header.created_by', 'gl_account')
            ->when($request->branch_id, function ($q) use ($request) {
                $q->whereHas('journal_entry_header', function ($q) use ($request) {
                    $q->where('branch_id', $request->branch_id);
                });
            })
            ->when($request->gl_id, function ($q) use ($request) {
                $q->where('gl_id', $request->gl_id);
            })
            ->get();

        $headers = ['Branch', 'GL Account', 'Debit Amount', 'Credit Amount', 'Remarks'];
        $data = $journalEntryDetails->map(function ($journalEntryDetail) {
            return [
                $journalEntryDetail->branch->name ?? '',
                $journalEntryDetail->gl_account->name ?? '',
                $journalEntryDetail->debit_amount,
                $journalEntryDetail->credit_amount,
                $journalEntryDetail->remarks,
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'journal_entry_details_report.csv');
    }
}
