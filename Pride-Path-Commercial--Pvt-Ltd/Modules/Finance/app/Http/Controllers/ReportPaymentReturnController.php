<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\BankAccount;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinancePaymentReturn;
use Yajra\DataTables\DataTables;

class ReportPaymentReturnController extends Controller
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
                $data = FinancePaymentReturn::with('branch', 'bank', 'gl_account')
                    ->when($request->branch, function ($q) use ($request) {
                        $q->where('branch_id', $request->branch);
                    })
                    ->when($request->bank, function ($q) use ($request) {
                        $q->where('bank_id', $request->bank);
                    })
                    ->when($request->date_from, function ($q) use ($request) {
                        $q->whereBetween('return_date', [$request->date_from . ' 00:00:00', $request->date_to . ' 23:59:59']);
                    });

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('type', function ($data) {
                        if ($data->type == 'OTP') {
                            return 'Other Payment';
                        } else if ($data->type == 'SPP') {
                            return 'Supplier Payment';
                        } else if ($data->type == 'SAP') {
                            return 'Advance Payment';
                        }
                    })
                    ->rawColumns(['type'])
                    ->make(true);
            }
            $branches = Branch::all();
            $banks = Bank::all();
            $bank_accounts = BankAccount::all();
            return view('finance::report_payment_return', compact('branches', 'banks', 'bank_accounts'));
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
        $paymentReturns = FinancePaymentReturn::with('branch', 'bank', 'gl_account')
            ->when($request->branch, function ($q) use ($request) {
                $q->where('branch_id', $request->branch);
            })
            ->when($request->date_from, function ($q) use ($request) {
                $q->whereBetween('return_date', [$request->date_from . ' 00:00:00', $request->date_to . ' 23:59:59']);
            })
            ->get();

        $headers = ['Branch', 'Bank', 'GL Account', 'Type', 'Ref no', 'Amount', 'Reason', 'Return Date'];
        $data = $paymentReturns->map(function ($paymentReturn) {
            if ($paymentReturn->type == 'OTP') {
                $type = 'Other Payment';
            } else if ($paymentReturn->type == 'SPP') {
                $type = 'Supplier Payment';
            } else if ($paymentReturn->type == 'SAP') {
                $type = 'Advance Payment';
            }
            return [
                $paymentReturn->branch->name ?? '',
                $paymentReturn->bank->bank_name ?? '',
                $paymentReturn->gl_account->name ?? '',
                $type,
                $paymentReturn->ref_no,
                $paymentReturn->amount,
                $paymentReturn->reason,
                $paymentReturn->return_date,
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'payment_return_report.csv');
    }
}
