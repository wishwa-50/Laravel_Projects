<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Bank;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceOtherPayment;
use Modules\Finance\app\Models\FinanceOtherPaymentDetail;
use Yajra\DataTables\DataTables;

class ReportOtherPaymentsDetailsController extends Controller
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
                $data = FinanceOtherPaymentDetail::with('other_payment_header.from_branch', 'gl_account', 'other_payment_header.bank')
                    ->when($request->branch_id, function ($q) use ($request) {
                        $q->whereHas('other_payment_header', function ($query) use ($request) {
                            $query->where('from_branch_id', $request->branch_id);
                        });
                    })
                    ->when($request->bank_id, function ($q) use ($request) {
                        $q->whereHas('other_payment_header', function ($query) use ($request) {
                            $query->where('bank_id', $request->bank_id);
                        });
                    })
                    ->when($request->gl_id, function ($q) use ($request) {
                        $q->where('gl_id', $request->gl_id);
                    })
                    ->whereHas('other_payment_header', function ($query) {
                        $query->whereNot('approve_status', 2);
                    });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function ($data) {
                        return $data->other_payment_header->from_branch->name ?? '';
                    })
                    ->addColumn('voucher_no', function ($data) {
                        return $data->other_payment_header->voucher_no ?? '';
                    })
                    ->addColumn('bank', function ($data) {
                        return $data->other_payment_header->bank->bank_name ?? '';
                    })
                    ->addColumn('gl_account', function ($data) {
                        return $data->gl_account->name ?? '';
                    })
                    ->addColumn('ref_no', function ($data) {
                        return $data->other_payment_header->ref_no ?? '';
                    })
                    ->addColumn('status', function ($data) {
                        if ($data->other_payment_header->approve_status === 1) {
                            return '<span class="badge bg-success m-1">Approved</span>';
                        } elseif ($data->other_payment_header->approve_status === 0) {
                            return '<span class="badge bg-danger m-1">Rejected</span>';
                        } else {
                            return '<span class="badge bg-warning m-1">Pending</span>';
                        }
                    })
                    ->addColumn('approved_by', function ($data) {
                        if ($data->other_payment_header->approve_status === 1) {
                            return $data->other_payment_header->approved_user->name ?? '';
                        } elseif ($data->other_payment_header->approve_status === 0) {
                            return $data->other_payment_header->rejected_user->name ?? '';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('approved_date', function ($data) {
                        if ($data->other_payment_header->approve_status === 1) {
                            return $data->other_payment_header->approved_date;
                        } elseif ($data->other_payment_header->approve_status === 0) {
                            return $data->other_payment_header->rejected_date;
                        } else {
                            return '';
                        }
                    })
                    ->rawColumns(['status'])
                    ->make(true);
            }
            $branches = Branch::all();
            $banks = Bank::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            return view('finance::report_other_payment_details', compact('branches', 'banks', 'gls'));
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
        $otherPayments = FinanceOtherPayment::with('gl_account', 'bank', 'branch')
            ->when($request->branch_id, function ($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            })
            ->when($request->bank_id, function ($q) use ($request) {
                $q->where('bank_id', $request->bank_id);
            })
            ->when($request->gl_id, function ($q) use ($request) {
                $q->where('gl_id', $request->gl_id);
            })
            ->get();

        $headers = ['Branch', 'Bank', 'GL Account', 'Reference', 'Description', 'Amount', 'Status', 'Approved / Rejected by', 'Approved / Rejected at'];
        $data = $otherPayments->map(function ($otherPayment) {
            if ($otherPayment->approve_status === 1) {
                $approved_by = $otherPayment->approved_user->name ?? '';
                $approved_date = $otherPayment->approved_date ?? '';
                $status = 'Approved';
            } elseif ($otherPayment->approve_status === 0) {
                $approved_by = $otherPayment->rejected_user->name ?? '';
                $approved_date = $otherPayment->rejected_date ?? '';
                $status = 'Rejected';
            } else {
                $approved_by = '';
                $approved_date = '';
                $status = 'Pending';
            }
            return [
                $otherPayment->branch->name ?? '',
                $otherPayment->bank->bank_name ?? '',
                $otherPayment->gl_account->name ?? '',
                $otherPayment->ref_no,
                $otherPayment->description,
                $otherPayment->amount,
                $status,
                $approved_by,
                $approved_date,
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'other_payment_details_report.csv');
    }
}
