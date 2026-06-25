<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceCategory;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceMainCategory;
use Modules\Finance\app\Models\FinanceSubCategory;
use Yajra\DataTables\DataTables;

class ReportGlActivityListController extends Controller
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
                $data = FinanceGlTransaction::with('gl_account.category.sub_category.main_category')
                    ->when($request->main_category_id, function ($q) use ($request) {
                        $q->whereHas('gl_account.sub_category', function ($q) use ($request) {
                            $q->where('main_category_id', $request->main_category_id);
                        });
                    })
                    ->when($request->sub_category_id, function ($q) use ($request) {
                        $q->whereHas('gl_account', function ($q) use ($request) {
                            $q->where('sub_category_id', $request->sub_category_id);
                        });
                    })
                    ->when($request->date_from, function ($q) use ($request) {
                        $q->whereBetween('transaction_date', [$request->date_from, $request->date_to]);
                    })
                    ->when($request->gl_id, function ($q) use ($request) {
                        $q->where('gl_id', $request->gl_id);
                    })
                    ->when($request->branch_id, function ($q) use ($request) {
                        $q->where('branch_id', $request->branch_id);
                    })
                    ->when($request->ref_no, function ($q) use ($request) {
                        $q->where('reference_no', $request->ref_no);
                    })
                    ->when($request->description, function ($q) use ($request) {
                        $q->where('description', $request->description);
                    })
                    ->where('status', 1)
                    ->whereHas('gl_account.sub_category', function ($q) use ($request) {
                        $q->whereNotIn('main_category_id', [7]);
                    })
                    ->orderBy('reference_no', 'asc');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('branch', function ($row) {
                        return $row->branch->name ?? '';
                    })
                    ->addColumn('main_category', function ($row) {
                        return $row->gl_account->category->sub_category->main_category->name;
                    })
                    ->addColumn('sub_category', function ($row) {
                        return $row->gl_account->category->sub_category->name;
                    })
                    ->addColumn('category', function ($row) {
                        return $row->gl_account->category->name;
                    })
                    ->addColumn('gl_account', function ($row) {
                        return $row->gl_account->name;
                    })
                    ->addColumn('reference_no', function ($row) {
                        return $row->reference_no;
                    })
                    ->make(true);
            }
            $main_categories = FinanceMainCategory::whereNotIn('id', [7])->get();
            $sub_categories = FinanceSubCategory::all();
            $categories = FinanceCategory::all();
            $gls = FinanceChartOfAccount::whereNull('inter_branch')->get();
            $branches = Branch::all();
            return view('finance::report_gl_activity_list', compact('main_categories', 'sub_categories', 'categories', 'gls', 'branches'));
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
        $glActivities = FinanceGlTransaction::with('gl_account', 'branch', 'gl_account.sub_category.main_category')
            ->when($request->main_category_id, function ($q) use ($request) {
                $q->whereHas('gl_account.sub_category', function ($q) use ($request) {
                    $q->where('main_category_id', $request->main_category_id);
                });
            })
            ->when($request->sub_category_id, function ($q) use ($request) {
                $q->whereHas('gl_account', function ($q) use ($request) {
                    $q->where('sub_category_id', $request->sub_category_id);
                });
            })
            ->when($request->gl_id, function ($q) use ($request) {
                $q->where('gl_id', $request->gl_id);
            })
            ->when($request->branch_id, function ($q) use ($request) {
                $q->where('branch_id', $request->branch_id);
            })
            ->where('status', 1)
            ->get();

        $headers = ['Main Category', 'Sub Category', 'GL Account', 'Transaction Type', 'Transaction Date', 'Transaction Category', 'Reference No', 'Branch'];
        $data = $glActivities->map(function ($glActivity) {
            return [
                $glActivity->gl_account->sub_category->main_category->name ?? '',
                $glActivity->gl_account->sub_category->name ?? '',
                $glActivity->gl_account->name ?? '',
                $glActivity->transaction_type,
                $glActivity->transaction_date,
                $glActivity->transaction_category,
                $glActivity->reference_no,
                $glActivity->branch->name ?? '',
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'gl_activity_list_report.csv');
    }
}
