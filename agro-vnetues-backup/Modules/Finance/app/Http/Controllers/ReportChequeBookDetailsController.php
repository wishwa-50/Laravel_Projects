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
use Modules\Admin\app\Models\ChequeBookRegistry;
use Yajra\DataTables\DataTables;

class ReportChequeBookDetailsController extends Controller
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
                $data = ChequeBookRegistry::with('bank', 'bankBranch')
                    ->when($request->bank, function ($q) use ($request) {
                        $q->where('bank_id', $request->bank);
                    })
                    ->when($request->bank_branch, function ($q) use ($request) {
                        $q->where('bank_branch_id', $request->bank_branch);
                    });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('bank', function ($data) {
                        return $data->bank->bank_name ?? '';
                    })
                    ->addColumn('bank_branch', function ($data) {
                        return $data->bankBranch->bank_branch_name ?? '';
                    })
                    ->addColumn('account_no', function ($data) {
                        return $data->account->account_name ?? '';
                    })
                    ->make(true);
            }
            $banks = Bank::all();
            $bank_branches = BankBranch::all();
            return view('finance::report_cheque_book_details', compact('banks', 'bank_branches'));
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
        $chequeBookRegistries = ChequeBookRegistry::with('bank', 'bankBranch')
            ->when($request->bank, function ($q) use ($request) {
                $q->where('bank_id', $request->bank);
            })
            ->when($request->bank_branch, function ($q) use ($request) {
                $q->where('bank_branch_id', $request->bank_branch);
            })
            ->get();

        $headers = ['Id', 'Bank', 'Bank Branch', 'Account No.', 'Cheque No.'];
        $data = $chequeBookRegistries->map(function ($chequeBookRegistry) {
            return [
                $chequeBookRegistry->id,
                $chequeBookRegistry->bank->bank_name ?? '',
                $chequeBookRegistry->bankBranch->bank_branch_name ?? '',
                $chequeBookRegistry->account->account_name ?? '',
                $chequeBookRegistry->cheque_no,
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'bank_transfer_list_report.csv');
    }
}
