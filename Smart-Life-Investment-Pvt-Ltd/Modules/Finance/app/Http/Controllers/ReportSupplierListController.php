<?php

namespace Modules\Finance\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\CsvExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceSupplier;
use Yajra\DataTables\DataTables;

class ReportSupplierListController extends Controller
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
                $data = FinanceSupplier::with('gl_account');
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->make(true);
            }
            $branches = Branch::all();
            return view('finance::report_supplier_list', compact('branches'));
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
        $suppliers = FinanceSupplier::with('gl_account')->get();

        $headers = ['Name', 'PV / NIC No', 'Address', 'GL Account', 'Contact no', 'Email'];
        $data = $suppliers->map(function ($supplier) {
            return [
                $supplier->name,
                $supplier->pv_nic_no,
                $supplier->address,
                $supplier->gl_account->name ?? '',
                $supplier->contact_no,
                $supplier->e_mail,
            ];
        })->toArray();

        return $this->csvExportService->export($headers, $data, 'supplier_list_report.csv');
    }
}
