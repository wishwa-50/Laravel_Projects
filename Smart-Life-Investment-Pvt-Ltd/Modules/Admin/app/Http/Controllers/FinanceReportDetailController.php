<?php

namespace Modules\Admin\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Finance\app\Models\FinanceCategory;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceReportMaster;
use Yajra\DataTables\DataTables;

class FinanceReportDetailController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-finance-report_details-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:admin-finance-report_details-view|admin-finance-report_details-update|admin-finance-report_details-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:admin-finance-report_details-update', ['only' => ['edit', 'update']]);
        $this->middleware('permission:admin-finance-report_details-delete', ['only' => ['destroy']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
                $data = FinanceReportMaster::with('details')->whereNotNull('report_category')->get();
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('report_name', function ($data) {
                        return $data->report_name ?? '';
                    })
                    ->addColumn('report_category', function ($data) {
                        return $data->report_category ?? '';
                    })
                    ->addColumn('action', function ($data) {
                        $buttons = '';
                        if (auth()->user()->can('admin-view-report_details')) {
                            $buttons .= ' <button class="btn btn-info btn-sm btn-show btnView m-1" data-data=\'' . json_encode($data) . '\'><i class="ri ri-newspaper-fill"></i></button>';
                        }
                        if (auth()->user()->can('admin-update-report_details')) {
                            $buttons .= ' <button class="btn btn-warning btn-sm btn-edit btnEdit" data-data=\'' . json_encode($data) . '\'><i class="ri ri-edit-2-fill"></i></button>';
                        }
                        if (auth()->user()->can('admin-delete-report_details')) {
                            $buttons .= '<button class="btn btn-danger btn-sm btn-delete m-1" onclick="handleDelete(\'' . route('admin.report_details.destroy', $data['id']) . '\', { _token: \'' . csrf_token() . '\' })"><i class="ri ri-delete-bin-line"></i></button>';
                        }
                        return $buttons;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
            }
            $glCategories = FinanceCategory::whereHas('sub_category', fn($q) => $q->whereNotIn('main_category_id', [6, 7]))->get();
            $glAccounts = FinanceChartOfAccount::whereHas('sub_category', fn($q) => $q->whereNotIn('main_category_id', [6, 7]))->get();
            return view('admin::finance.report_details', compact('glCategories', 'glAccounts'));
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $data = $request->all();
            $data['status'] = 'active';
            $data['created_by'] = auth()->user()->id;
            $report = FinanceReportMaster::create($data);
            foreach ($request->category_id as $key => $value) {
                $report->details()->create([
                    'report_id' => $report->id,
                    'category_id' => $value,
                    'gl_id' => $request->gl_id[$key] ?? null,
                ]);
            }
            DB::commit();
            return response()->json(['message' => 'Finance Report Detail Created Successfully ', 'status' => true]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Show the specified resource.
     */
    public function show($id)
    {
        return view('admin::show');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        return view('admin::edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, FinanceReportMaster $report_detail): JsonResponse
    {
        DB::beginTransaction();
        try {
            $report_detail->update($request->all());
            if ($request->category_id) {
                $report_detail->details()->delete();
                foreach ($request->category_id as $key => $value) {
                    $report_detail->details()->create([
                        'report_id' => $report_detail->id,
                        'category_id' => $value,
                    ]);
                }
            }
            if ($request->gl_id) {
                $report_detail->details()->delete();
                foreach ($request->gl_id as $key => $value) {
                    $report_detail->details()->create([
                        'report_id' => $report_detail->id,
                        'gl_id' => $value,
                    ]);
                }
            }
            DB::commit();
            return response()->json(['message' => 'Finance Report Detail Updated Successfully ', 'status' => true]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
    }
}
