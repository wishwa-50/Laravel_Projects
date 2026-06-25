<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankBranch;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceBankTransfer;
use Yajra\DataTables\DataTables;

class ReportBankTransferListController extends Controller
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
                $data = FinanceBankTransfer::with('from_bank', 'to_bank', 'bank_branch')
                    ->when($request->from_bank, function ($q) use ($request) {
                        $q->where('from_bank_id', $request->from_bank);
                    })
                    ->when($request->to_bank, function ($q) use ($request) {
                        $q->where('to_bank_id', $request->to_bank);
                    })
                    ->when($request->bank_branch, function ($q) use ($request) {
                        $q->where('bank_branch_id', $request->bank_branch);
                    })
                    ->when($request->date_from, function ($q) use ($request) {
                        $q->whereBetween('created_date', [$request->date_from . ' 00:00:00', $request->date_to . ' 23:59:59']);
                    });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->make(true);
            }
            $banks = Bank::all();
            $bank_branches = BankBranch::all();
            return view('finance::report_bank_transfer_list', compact('banks', 'bank_branches'));
        } catch (\Throwable $th) {
            //throw $th;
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
        $bankTransfers = FinanceBankTransfer::with('from_bank', 'to_bank', 'bank_branch')
            ->when($request->from_bank, function ($q) use ($request) {
                $q->where('from_bank_id', $request->from_bank);
            })
            ->when($request->to_bank, function ($q) use ($request) {
                $q->where('to_bank_id', $request->to_bank);
            })
            ->when($request->bank_branch, function ($q) use ($request) {
                $q->where('bank_branch_id', $request->bank_branch);
            })
            ->when($request->date_from, function ($q) use ($request) {
                $q->whereBetween('created_date', [$request->date_from . ' 00:00:00', $request->date_to . ' 23:59:59']);
            })
            ->get();

        $headers = ['From Bank', 'To Bank', 'Bank Branch', 'Amount', 'Description'];
        $data = $bankTransfers->map(function ($bankTransfer) {
            return [
                $bankTransfer->from_bank->bank_name,
                $bankTransfer->to_bank->bank_name,
                $bankTransfer->bank_branch->bank_branch_name,
                $bankTransfer->amount,
                $bankTransfer->description,
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'bank_transfer_list_report.csv');
    }
}
