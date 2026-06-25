<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceProduct;
use Modules\Finance\app\Models\FinanceProductStock;
use Modules\Finance\app\Models\FinanceSupplier;
use Yajra\DataTables\DataTables;

class ReportStockDetailsController extends Controller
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
                $data = FinanceProductStock::with('gl_account', 'supplier', 'branch', 'product')
                    ->when($request->branch_id, function ($q) use ($request) {
                        $q->where('branch_id', $request->branch_id);
                    })
                    ->when($request->supplier_id, function ($q) use ($request) {
                        $q->where('supplier_id', $request->supplier_id);
                    })
                    ->when($request->gl_id, function ($q) use ($request) {
                        $q->where('finance_product_stocks.gl_id', $request->gl_id);
                    })
                    ->whereHas('product', function ($q) use ($request) {
                        $q->whereNot('product_type', 4);
                    })
                    ->where('remaining_qty', '>', 0);
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->make(true);
            }
            $branches = Branch::all();
            $suppliers = FinanceSupplier::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            return view('finance::report_stock_details', compact('branches', 'suppliers', 'gls'));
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
        $stockDetails = FinanceProductStock::with('gl_account', 'supplier', 'branch', 'product')
            ->when($request->branch, function ($q) use ($request) {
                $q->where('branch_id', $request->branch);
            })
            ->when($request->supplier, function ($q) use ($request) {
                $q->where('supplier_id', $request->supplier);
            })
            ->when($request->gl_id, function ($q) use ($request) {
                $q->where('gl_id', $request->gl_id);
            })
            ->where('remaining_qty', '>', 0)
            ->get();

        $headers = ['Branch', 'Supplier', 'GL Account', 'Item', 'Stock'];
        $data = $stockDetails->map(function ($stockDetail) {
            return [
                $stockDetail->branch->name ?? '',
                $stockDetail->supplier->name ?? '',
                $stockDetail->gl_account->name ?? '',
                $stockDetail->product->product_name ?? '',
                $stockDetail->remaining_qty,
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'stock_details_report.csv');
    }
}
