<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceGoodsReceivedNoteHeader;
use Modules\Finance\app\Models\FinanceSupplier;
use Yajra\DataTables\DataTables;

class ReportGrnListController extends Controller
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
        if ($request->ajax()) {
            $data = FinanceGoodsReceivedNoteHeader::with('goods_received_note_details', 'supplier', 'gl_account', 'goods_received_note_details.item')
                ->when($request->branch, function ($q) use ($request) {
                    $q->where('branch_id', $request->branch);
                })
                ->when($request->supplier, function ($q) use ($request) {
                    $q->where('supplier_id', $request->supplier);
                });
            return DataTables::of($data)
                ->addIndexColumn()
                ->make(true);
        }
        $branches = Branch::all();
        $suppliers = FinanceSupplier::all();
        return view('finance::report_grn_list', compact('branches', 'suppliers'));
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
        $grnLists = FinanceGoodsReceivedNoteHeader::with('goods_received_note_details', 'supplier', 'gl_account', 'goods_received_note_details.item')
            ->when($request->branch, function ($q) use ($request) {
                $q->where('branch_id', $request->branch);
            })
            ->get();

        $headers = ['Id', 'Supplier', 'GL Account', 'Bill No.', 'Reference', 'Total Qty', 'Gross Amount'];
        $data = $grnLists->map(function ($grnList) {
            return [
                $grnList->id,
                $grnList->supplier->name ?? '',
                $grnList->gl_account->name ?? '',
                $grnList->bill_no,
                $grnList->reference,
                $grnList->total_qty,
                $grnList->total_amount,
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'grn_list_report.csv');
    }
}
