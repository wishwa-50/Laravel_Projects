<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceFixedAsset;
use Modules\Finance\app\Models\FinanceFixedAssetMainCategory;
use Modules\Finance\app\Models\FinanceFixedAssetSubCategory;
use Yajra\DataTables\DataTables;

class ReportFixedAssetDetailsController extends Controller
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
                $data = FinanceFixedAsset::with('branch', 'fa_sub_category', 'glCost', 'depreciations', 'accumilatedDepreciation')
                    ->when($request->branch, function ($q) use ($request) {
                        $q->where('branch_id', $request->branch);
                    })
                    ->when($request->sub_category, function ($q) use ($request) {
                        $q->where('sub_category_id', $request->sub_category);
                    })
                    ->when($request->main_category, function ($q) use ($request) {
                        $q->whereHas('fa_sub_category.fa_main_category', function ($q) use ($request) {
                            $q->where('id', $request->main_category);
                        });
                    })
                    ->when($request->status != null, function ($q) use ($request) {
                        $q->where('status', $request->status);
                    })
                    ->orderBy('id', 'ASC');

                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('fa_sub_category', function ($data) {
                        return $data->fa_sub_category->name ?? '';
                    })
                    ->addColumn('gl_cost', function ($data) {
                        return $data->glCost->name ?? '';
                    })
                    ->addColumn('depreciation', function ($data) {
                        return $data->depreciations->name ?? '';
                    })
                    ->addColumn('accumilated_depreciation', function ($data) {
                        return $data->accumilatedDepreciation->name ?? '';
                    })
                    ->addColumn('main_category', function ($data) {
                        return $data->fa_sub_category->fa_main_category->name;
                    })
                    ->addColumn('status', function ($data) {
                        if ($data->status == 1) {
                            return '<span class="badge bg-success text-center">Active</span>';
                        } else {
                            return '<span class="badge bg-danger text-center">Disposed</span>';
                        }
                    })
                    ->rawColumns(['status'])
                    ->make(true);
            }
            $branches = Branch::all();
            $main_categories = FinanceFixedAssetMainCategory::all();
            $sub_categories = FinanceFixedAssetSubCategory::all();
            return view('finance::report_fixed_asset_details', compact('branches', 'main_categories', 'sub_categories'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
        $branches = Branch::all();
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
        $fixedAssets = FinanceFixedAsset::with('branch', 'fa_sub_category', 'glCost', 'depreciations', 'accumilatedDepreciation')
            ->when($request->sub_category, function ($q) use ($request) {
                $q->where('sub_category', $request->sub_category);
            })
            ->when($request->main_category, function ($q) use ($request) {
                $q->whereHas('fa_sub_category.fa_main_category', function ($q) use ($request) {
                    $q->where('id', $request->main_category);
                });
            })
            ->where('approve_status', 1)
            ->orderBy('id', 'ASC')
            ->get();

        $headers = ['Main Category', 'Sub Category', 'Name', 'Quantity', 'Cost Amount', 'Purchase Date', 'Depriciation Method', 'Life Time', 'Depriciation Amount', 'GL Cost', 'Depriciation', 'Accumilated Depriciation'];
        $data = $fixedAssets->map(function ($fixedAsset) {
            return [
                $fixedAsset->fa_sub_category->fa_main_category->name ?? '',
                $fixedAsset->fa_sub_category->name ?? '',
                $fixedAsset->name,
                $fixedAsset->qty,
                $fixedAsset->cost_amount,
                $fixedAsset->purchase_date,
                $fixedAsset->depreciation_method,
                $fixedAsset->life_time,
                $fixedAsset->depreciation_amount,
                FinanceChartOfAccount::find($fixedAsset->gl_cost)->name ?? '',
                FinanceChartOfAccount::find($fixedAsset->depreciation)->name ?? '',
                FinanceChartOfAccount::find($fixedAsset->accumilated_depreciation)->name ?? '',
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'fixed_asset_details_report.csv');
    }
}
