<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AccountCenterService;
use App\Models\InsuranceCompany;
use App\Http\Requests\UpdateInsuaranceCompaniesRequest;
use App\Http\Requests\StoreInsuaranceCompaniesRequest;

class InsuranceCompanyController extends Controller
{
    protected $accountCenterService;
    protected $loanScheduleService;

    public function __construct(AccountCenterService $accountCenterService, \App\Services\LoanScheduleService $loanScheduleService)
    {
        $this->accountCenterService = $accountCenterService;
        $this->loanScheduleService = $loanScheduleService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $companies = InsuranceCompany::orderBy('created_at', 'desc');
            return \Yajra\DataTables\Facades\DataTables::of($companies)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $editBtn = '<button type="button" class="btn btn-sm btn-outline-primary border-0 rounded-circle me-1" onclick=\'editInsuranceCompany(' . json_encode($row) . ')\'><i class="bi bi-pencil"></i></button>';
                    $deleteBtn = '<button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle" onclick=\'deleteInsuranceCompany(' . $row->id . ')\'><i class="bi bi-trash"></i></button>';
                    return '<div class="d-flex justify-content-center gap-1">' . $editBtn . $deleteBtn . '</div>';
                })
                ->addColumn('contact_info', function ($row) {
                    $html = '<div><i class="bi bi-telephone-fill me-1 text-muted"></i>' . ($row->contact_mobile ?: 'N/A') . '</div>';
                    if ($row->contact_email) {
                        $html .= '<small class="text-muted"><i class="bi bi-envelope me-1"></i>' . $row->contact_email . '</small>';
                    }
                    return $html;
                })
                ->addColumn('status', function ($row) {
                    return $row->status 
                        ? '<span class="badge bg-success">Active</span>' 
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->rawColumns(['action', 'contact_info', 'status'])
                ->make(true);
        }
        return view('pages.InsuranceCompanies.InsuranceCompaniesCreate');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pages.InsuranceCompanies.InsuranceCompaniesCreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreInsuaranceCompaniesRequest $request)
    {
        InsuranceCompany::create($request->all());

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Insurance company created successfully.']);
        }

        return redirect()->back()->with('success', 'Insurance company created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInsuaranceCompaniesRequest $request, InsuranceCompany $for_insurance_lease_company)
    {
        $for_insurance_lease_company->update($request->all());

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Insurance company updated successfully.']);
        }

        return redirect()->back()->with('success', 'Insurance company updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InsuranceCompany $for_insurance_lease_company)
    {
        $for_insurance_lease_company->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Insurance company deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Insurance company deleted successfully.');
    }
}
