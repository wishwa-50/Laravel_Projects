<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceMainCategory;
use Modules\Finance\app\Models\FinanceSubCategory;
use Modules\Finance\app\Models\FinanceCategory;
use Yajra\DataTables\DataTables;

class ReportGlListController extends Controller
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
                $data = FinanceChartOfAccount::with('category.sub_category.main_category')
                    ->when($request->main_category_id, function ($query) use ($request) {
                        $query->whereHas('sub_category.main_category', function ($q) use ($request) {
                            $q->where('id', $request->main_category_id);
                        });
                    })
                    ->when($request->sub_category_id, function ($query) use ($request) {
                        $query->where('sub_category_id', $request->sub_category_id);
                    })
                    ->when($request->category_id, function ($query) use ($request) {
                        $query->where('category_id', $request->category_id);
                    })
                    ->orderBy('main_category_id', 'asc');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('main_category', function ($row) {
                        return $row->category->sub_category->main_category->name;
                    })
                    ->addColumn('sub_category', function ($row) {
                        return $row->category->sub_category->name;
                    })
                    ->addColumn('category', function ($row) {
                        return $row->category->name;
                    })
                    ->addColumn('account_name', function ($row) {
                        return $row->name;
                    })
                    ->make(true);
            }

            $main_categories = FinanceMainCategory::whereNotIn('id', [7])->get();
            $sub_categories = FinanceSubCategory::all();
            $categories = FinanceCategory::all();
            return view('finance::report_gl_list', compact('main_categories', 'sub_categories', 'categories'));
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
        $glLists = FinanceChartOfAccount::with('sub_category', 'sub_category.main_category')
            ->when($request->main_category, function ($query) use ($request) {
                $query->whereHas('sub_category.main_category', function ($q) use ($request) {
                    $q->where('id', $request->main_category);
                });
            })
            ->when($request->sub_category, function ($query) use ($request) {
                $query->where('sub_category_id', $request->sub_category);
            })
            ->get();

        $headers = ['Main Category Name', 'Sub Category Name', 'Account Code', 'Account Name', 'Cash / Bank'];
        $data = $glLists->map(function ($glList) {
            return [
                $glList->sub_category->main_category->name ?? '',
                $glList->sub_category->name ?? '',
                $glList->gl_code,
                $glList->name,
                $glList->is_cash_bank ? 'Cash / Bank' : 'N/A',
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'gl_list_report.csv');
    }

    public function getSubCategory(Request $request)
    {
        try {
            return FinanceSubCategory::when($request->main_category_id, function ($q) use ($request) {
                $q->where('main_category_id', $request->main_category_id);
            })->get();
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getCategory(Request $request)
    {
        try {
            return FinanceCategory::when($request->sub_category_id, function ($q) use ($request) {
                $q->where('sub_category_id', $request->sub_category_id);
            })->get();
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
