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
use Modules\Finance\app\Models\FinancePettyCash;
use Modules\Finance\app\Models\FinancePettyCashDetail;
use Modules\Finance\app\Models\FinancePettyCashHeader;
use Yajra\DataTables\DataTables;

class ReportPettyCashDetailsController extends Controller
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
                $data = FinancePettyCashDetail::with('gl_account', 'petty_cash_header', 'petty_cash_header.petty_cash')
                    ->when($request->branch_id, function ($q) use ($request) {
                        $q->whereHas('petty_cash_header', function ($q) use ($request) {
                            $q->where('from_branch_id', $request->branch_id);
                        });
                    })
                    ->when($request->gl_id, function ($q) use ($request) {
                        $q->where('gl_id', $request->gl_id);
                    });
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function ($data) {
                        return $data->petty_cash_header->from_branch->name ?? '';
                    })
                    ->addColumn('voucher_no', function ($data) {
                        return $data->petty_cash_header->voucher_no ?? '';
                    })
                    ->addColumn('petty_cash', function ($data) {
                        return $data->petty_cash_header->petty_cash->name ?? '';
                    })
                    ->addColumn('gl_account', function ($data) {
                        return $data->gl_account->name ?? '';
                    })
                    ->addColumn('ref_no', function ($data) {
                        return $data->petty_cash_header->ref_no ?? '';
                    })
                    ->addColumn('amount', function ($data) {
                        return $data->amount ?? '';
                    })
                    ->addColumn('status', function ($data) {
                        if ($data->petty_cash_header->approve_status === 1) {
                            if ($data->petty_cash_header->is_remberse === 1) {
                                return '<span class="badge bg-primary m-1">Reimbursed</span>';
                            } else {
                                return '<span class="badge bg-success m-1">Approved</span>';
                            }
                        } elseif ($data->petty_cash_header->approve_status === 0) {
                            return '<span class="badge bg-danger m-1">Rejected</span>';
                        } else {
                            return '<span class="badge bg-warning m-1">Pending</span>';
                        }
                    })
                    ->addColumn('approved_by', function ($data) {
                        if ($data->petty_cash_header->approve_status === 1) {
                            if ($data->petty_cash_header->is_remberse === 1) {
                                return $data->petty_cash_header->reimburse_user->name ?? '';
                            } else {
                                return $data->petty_cash_header->approved_user->name ?? '';
                            }
                        } elseif ($data->petty_cash_header->approve_status === 0) {
                            return $data->petty_cash_header->rejected_user->name ?? '';
                        } else {
                            return '';
                        }
                    })
                    ->addColumn('approved_date', function ($data) {
                        if ($data->petty_cash_header->approve_status === 1) {
                            if ($data->petty_cash_header->is_remberse === 1) {
                                return $data->petty_cash_header->remberse_date ?? '';
                            } else {
                                return $data->petty_cash_header->approved_date ?? '';
                            }
                        } elseif ($data->petty_cash_header->approve_status === 0) {
                            return $data->petty_cash_header->rejected_date;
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
            return view('finance::report_petty_cash_details', compact('branches', 'banks', 'gls'));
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
        $pettyCashes = FinancePettyCashHeader::with('petty_cash_details.gl_account', 'petty_cash', 'from_branch')
            ->when($request->branch_id, function ($q) use ($request) {
                $q->where('from_branch_id', $request->branch_id);
            })
            ->when($request->gl_id, function ($q) use ($request) {
                $q->where('gl_id', $request->gl_id);
            })
            ->get();

        $headers = ['Branch', 'Bank', 'Reference', 'Description', 'Amount', 'Balance', 'Status', 'Approved / Rejected by', 'Approved / Rejected at'];
        $data = $pettyCashes->map(function ($pettyCash) {
            if ($pettyCash->approve_status === 1) {
                $approved_by = $pettyCash->approved_user->name ?? '';
                $approved_date = $pettyCash->approved_date ?? '';
                $status = 'Approved';
            } elseif ($pettyCash->approve_status === 0) {
                $approved_by = $pettyCash->rejected_user->name ?? '';
                $approved_date = $pettyCash->rejected_date ?? '';
                $status = 'Rejected';
            } else {
                $approved_by = '';
                $approved_date = '';
                $status = 'Pending';
            }
            return [
                $pettyCash->from_branch->name ?? '',
                $pettyCash->petty_cash->name ?? '',
                $pettyCash->ref_no,
                $pettyCash->description,
                $pettyCash->amount,
                $pettyCash->balance,
                $status,
                $approved_by,
                $approved_date,
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'petty_cash_details_report.csv');
    }
}
