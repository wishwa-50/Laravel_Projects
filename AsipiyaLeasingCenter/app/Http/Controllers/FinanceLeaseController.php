<?php

namespace App\Http\Controllers;

use App\Models\FinanceLease;
use App\Http\Requests\FinanceLease\StoreFinanceLeaseRequest;
use App\Models\Center;
use App\Models\Customer;
use App\Models\CustomerLeasing;
use App\Models\CustomerLoan;
use App\Models\FullCalculation;
use App\Models\Introducers;
use App\Models\LeasingChequeDefine;
use App\Models\LeasingChequeDefineItem;
use App\Models\LeasingGuarantor;
use App\Models\LeasingLoan;
use App\Models\LeasingVehicle;
use App\Models\Product;
use App\Models\Route;
use App\Models\AppSettings;
use App\Services\AccountCenterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Installments;
use App\Models\LoanDocument;
use App\Models\LoanGuarantor;
use App\Models\LoanLogs;
use App\Models\LoanOtherCharges;
use App\Models\DisbursementChargesCategories;
use App\Services\LoanScheduleService;
use Carbon\Carbon;
use App\Models\PdcSecurity;
use App\Models\PdcChequeDetail;
use App\Models\PdcCrBookDetail;
use App\Models\PdcDeedDetail;
use App\Models\CustomerLeasingLoanHasCrDoc;
use App\Models\CrDocsHasDoc;
use App\Http\Requests\FinanceLease\SaveLeaseCustomerRequest;
use App\Http\Requests\FinanceLease\SaveLeaseGuarantorRequest;
use App\Http\Requests\FinanceLease\SaveLeaseIntroducerRequest;
use App\Http\Requests\FinanceLease\SaveLeaseVehicleRequest;
use App\Http\Requests\FinanceLease\SaveLeaseInsuranceRequest;
use App\Http\Requests\FinanceLease\SaveLeaseProductRequest;
use App\Http\Requests\FinanceLease\SaveLeasePdcRequest;
use App\Http\Requests\FinanceLease\SaveLeaseCrDocsRequest;
use App\Http\Requests\FinanceLease\SaveLeaseChequeRequest;

class FinanceLeaseController extends Controller
{
    protected $accountCenterService;

    public function __construct(AccountCenterService $accountCenterService)
    {
        $this->accountCenterService = $accountCenterService;
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $records = Introducers::orderBy('created_at', 'desc');
            return \Yajra\DataTables\Facades\DataTables::of($records)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $rowData = htmlspecialchars(json_encode($row), ENT_QUOTES, 'UTF-8');
                    $editBtn = '<button type="button" class="btn btn-sm btn-outline-primary border-0 rounded-circle me-1" onclick="editIntroducer(' . $rowData . ')"><i class="bi bi-pencil"></i></button>';
                    $deleteBtn = '<button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle" onclick="deleteIntroducer(' . $row->id . ')"><i class="bi bi-trash"></i></button>';
                    return '<div class="d-flex justify-content-center gap-1">' . $editBtn . $deleteBtn . '</div>';
                })
                ->addColumn('contact_info', function ($row) {
                    $html = '<div><i class="bi bi-telephone me-1 text-muted"></i>' . ($row->primary_contact ?: 'N/A') . '</div>';
                    if ($row->email) {
                        $html .= '<div class="small text-muted"><i class="bi bi-envelope me-1"></i>' . $row->email . '</div>';
                    }
                    return $html;
                })
                ->addColumn('status', function ($row) {
                    return $row->status
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('type_badge', function ($row) {
                    $color = $row->introducer_type === 'Agency' ? 'primary' : 'info';
                    return '<span class="badge bg-' . $color . '">' . $row->introducer_type . '</span>';
                })
                ->rawColumns(['action', 'contact_info', 'status', 'type_badge'])
                ->make(true);
        }
        return view('pages.Introducers.IntroducersCreate');
    }

    private function getLeaseFormData($id = null)
    {
        $leasing = null;
        if ($id) {
            $leasing = CustomerLeasing::with([
                'customer',
                'introducer',
                'loan.product',
                'guarantors.customer',
                'pdcSecurity.chequeDetails',
                'pdcSecurity.crBookDetails',
                'pdcSecurity.deedDetails',
                'chequeDefine.items',
                'crDocs.docs',
                // Added vehicle relationships to prevent N+1 queries
                'vehicle.images',
                'vehicle.vehicleType',
                'vehicle.vehicleMake',
                'vehicle.vehicleModel',
                'vehicle.supplier',
                'vehicle.insuranceCompany'
            ])->find($id);
        }

        $routes = Route::where('branch_id', session('branch_id'))->get();
        $products = Product::with('product_has_items', 'required_documents', 'additional_charges')->get();
        $centers = Center::whereHas('route', function ($q) {
            $q->where('branch_id', session('branch_id'));
        })->get();

        $customers = Customer::get(['id', 'full_name', 'first_name', 'last_name', 'customer_code', 'new_nic', 'contact_no', 'acc_center_cus_id']);

        // Append data for each customer
        $customers->each(function ($c) {
            $c->active_loans_count = CustomerLoan::where('customer_id', $c->id)
                ->where('loan_status', 'active')
                ->count();
        });

        $lendingOfficersData = $this->accountCenterService->getSystemUsers();
        $lendingOfficers = collect($lendingOfficersData)->map(function ($u) {
            return (object) [
                'id' => $u['idUser'] ?? null,
                'Full_Name' => $u['full_name'] ?? 'N/A'
            ];
        });

        $creditOfficersData = $this->accountCenterService->getBranchCreditOfficers(session('branch_id'));
        $creditOfficers = collect($creditOfficersData['data'] ?? [])->map(function ($u) {
            return (object) [
                'id' => $u['idUser'] ?? $u['id'] ?? null,
                'Full_Name' => $u['full_name'] ?? $u['Full_Name'] ?? 'N/A'
            ];
        });

        // Fetch collection day statuses from AppSettings
        $appSettings = AppSettings::first();
        $collectionDays = [
            'monday' => $appSettings->collection_status_monday ?? 0,
            'tuesday' => $appSettings->collection_status_tuesday ?? 0,
            'wednesday' => $appSettings->collection_status_wednesday ?? 0,
            'thursday' => $appSettings->collection_status_thursday ?? 0,
            'friday' => $appSettings->collection_status_friday ?? 0,
            'saturday' => $appSettings->collection_status_saturday ?? 0,
            'sunday' => $appSettings->collection_status_sunday ?? 0,
        ];

        $maxInstalmentDays = [
            'daily' => $appSettings->first_installment_max_daily ?? null,
            'weekly' => $appSettings->first_installment_max_weekly ?? null,
            'monthly' => $appSettings->first_installment_max_monthly ?? null,
        ];

        $maximumLoansForCustomer = $appSettings->maximum_loans_for_customer ?? 1;

        // Fetch Banks (Server-Side)
        $banks = [];
        try {
            $lankaPay = new \App\Http\Controllers\LiveLankaPayController();
            $banks = $lankaPay->getBanksList();
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Failed to fetch banks map: ' . $e->getMessage());
        }

        // Fetch All Active Introducers
        $introducers = \App\Models\Introducers::all();

        // Fetch Vehicle Related Data
        $vehicleTypes = \App\Models\VehicleType::all();
        $vehicleMakes = \App\Models\VehicleMake::all();
        $vehicleModels = \App\Models\VehicleModel::all();
        $suppliers = \App\Models\Suppliers::all();
        $valuationCompanies = \App\Models\ValuationCompany::all();
        $insuranceCompanies = \App\Models\InsuranceCompany::all();

        return compact(
            'leasing',
            'routes',
            'products',
            'centers',
            'customers',
            'lendingOfficers',
            'creditOfficers',
            'collectionDays',
            'maxInstalmentDays',
            'maximumLoansForCustomer',
            'appSettings',
            'banks',
            'introducers',
            'vehicleTypes',
            'vehicleMakes',
            'vehicleModels',
            'suppliers',
            'valuationCompanies',
            'insuranceCompanies'
        );
    }

    public function create(Request $request)
    {
        $data = $this->getLeaseFormData($request->id);
        return view('pages.FinanceLease.create', $data);
    }

    public function store(StoreFinanceLeaseRequest $request)
    {
        try {
            $validated = $request->validated();
            $leaseId = $validated['customer_leasing_id'];

            // 1. Fetch the Draft Lease with all parts for consolidation
            $lease = CustomerLeasing::with([
                'customer',
                'introducer',
                'vehicle.vehicleType',
                'vehicle.vehicleMake',
                'vehicle.vehicleModel',
                'vehicle.supplier',
                'vehicle.insuranceCompany',
                'loan.product',
                'guarantors.customer',
                'pdcSecurity.chequeDetails',
                'pdcSecurity.crBookDetails',
                'pdcSecurity.deedDetails',
                'chequeDefine.items',
                'crDocs.docs'
            ])->findOrFail($leaseId);

            // 2. Financial Calculations (Ported from CustomerLoanController)
            $loanAmount = (float) $validated['loan_amount'];
            $interestRate = (float) $validated['interest_rate'];
            $collectionPeriod = (int) $validated['collection_period'];
            $productId = $validated['product_id'];

            $product = Product::with('additional_charges', 'product_has_items')->find($productId);
            if (!$product) {
                return response()->json(['success' => false, 'message' => 'Product not found.'], 404);
            }

            // Interest Normalization
            $unitDays = [
                'days' => 1,
                'per_day' => 1,
                'per_days' => 1,
                'weeks' => 7.5,
                'per_week' => 7.5,
                'months' => 30,
                'per_month' => 30,
                'per_months' => 30,
                'year' => 360,
                'per_year' => 360,
            ];

            $loanPeriod = $collectionPeriod; // For Lease, period is usually collection count
            $loanUnitDays = $unitDays[$product->loan_period_type ?? 'months'] ?? 30;
            $interestUnitDays = $unitDays[$product->interest_period_type ?? 'per_month'] ?? 30;
            $totalInterestRate = $interestRate * ($loanUnitDays / $interestUnitDays);

            // Basic Interest (Flat Rate)
            $interestAmount = round($loanAmount * ($totalInterestRate / 100) * ($loanPeriod / ($loanUnitDays == 30 ? 1 : 1)), 2); // Simple flat logic
            // Note: If loanPeriod is months, we just multiply. If it's weeks, we need to balance.
            // Simplified for consistency with provided store logic:
            $interestAmount = round($loanAmount * ($totalInterestRate / 100) * $loanPeriod, 2);
            $totalPayable = $loanAmount + $interestAmount;

            // Savings & Charges
            $itemId = $lease->loan->product_item_id ?? null;
            $item = $itemId ? $product->product_has_items->where('id', $itemId)->first() : null;

            $pCharges = [];
            if ($product->additional_charges) {
                foreach ($product->additional_charges as $charge) {
                    $pCharges[] = [
                        'id' => $charge->id,
                        'description' => $charge->description,
                        'deduction_type' => $charge->deduction_type,
                        'value_type' => $charge->value_type,
                        'value' => $charge->value
                    ];
                }
            }

            $totalFirstInstCharges = 0;
            if ($product->additional_charges) {
                foreach ($product->additional_charges as $charge) {
                    if (str_contains(strtolower($charge->deduction_type), 'first')) {
                        $totalFirstInstCharges += (strtolower($charge->value_type) === 'percentage')
                            ? round($loanAmount * ((float) $charge->value / 100), 2)
                            : round((float) $charge->value, 2);
                    }
                }
            }

            $isSetupInstallment = ($product->saving_collection_type === 'as_first_installment' || $totalFirstInstCharges > 0);
            $totalInstallmentCount = $isSetupInstallment ? ($collectionPeriod + 1) : $collectionPeriod;

            // Savings logic
            $savingAmountTotal = 0;
            $savingAmountPerInst = 0;
            if ($product->saving_account_status === 'active' && ($product->saving_collection_type === 'deduct_from_installment' || $product->saving_collection_type === 'as_first_installment')) {
                $savingVal = (float) ($item ? ($item->saving_amount ?? $product->saving_amount) : $product->saving_amount);
                $isPercentage = ($product->saving_amount_type === 'percentage');
                $baseSaving = $isPercentage ? ($loanAmount * ($savingVal / 100)) : $savingVal;

                if ($product->saving_collection_type === 'as_first_installment') {
                    $savingAmountTotal = $baseSaving * $collectionPeriod;
                    $savingAmountPerInst = 0;
                } else {
                    $savingAmountPerInst = $baseSaving;
                    $savingAmountTotal = $baseSaving * $totalInstallmentCount;
                }
            }

            // Charges Breakdown
            $totalInstallmentCharges = 0;
            $totalDisbursementCharges = 0;
            $otherChargesOnEveryInstallments = 0;
            $calculatedCharges = [];

            if ($product->additional_charges) {
                foreach ($product->additional_charges as $charge) {
                    $amount = (strtolower($charge->value_type) === 'percentage')
                        ? round($loanAmount * ((float) $charge->value / 100), 2)
                        : round((float) $charge->value, 2);

                    $type = strtolower($charge->deduction_type);
                    if (str_contains($type, 'disbursement'))
                        $totalDisbursementCharges += $amount;
                    elseif (str_contains($type, 'first'))
                        $totalFirstInstCharges += $amount; // Already added above but for consistency
                    elseif (str_contains($type, 'installment')) {
                        $otherChargesOnEveryInstallments += $amount;
                        $totalInstallmentCharges += $amount;
                    }

                    $calculatedCharges[] = [
                        'description' => $charge->description,
                        'deduction_type' => $charge->deduction_type,
                        'amount' => $amount,
                        'type' => 'when_lease_created'
                    ];
                }
            }

            $totalInstallmentChargesAll = round($totalInstallmentCharges * $totalInstallmentCount, 2);
            $grandTotalPayable = round($totalPayable + $savingAmountTotal + $totalInstallmentChargesAll + $totalFirstInstCharges, 2);
            $baseInstallment = $collectionPeriod > 0 ? ($totalPayable / $collectionPeriod) : 0;
            $installmentAmount = round($baseInstallment + ($product->saving_collection_type === 'as_first_installment' ? 0 : $savingAmountPerInst) + $totalInstallmentCharges, 2);
            $totalOtherCharges = round($totalDisbursementCharges + $totalFirstInstCharges + $totalInstallmentChargesAll, 2);
            $disburseAmount = round($loanAmount - $totalDisbursementCharges, 2);

            $userId = Auth::id();

            // 3. Document Preparation (Base64 for Approval)
            $leaseDocs = [];
            if ($lease->crDocs && $lease->crDocs->docs) {
                foreach ($lease->crDocs->docs as $doc) {
                    // Skip records with no path to avoid reading directories
                    if (empty($doc->path))
                        continue;

                    $filePath = storage_path('app/public/' . $doc->path);

                    if (file_exists($filePath) && is_file($filePath)) {
                        $leaseDocs['doc_' . $doc->id] = $doc->path;
                        $leaseDocs['base64_' . $doc->id] = base64_encode(file_get_contents($filePath));
                    }
                }
            }

            // Consolidated Data Payload
            $consolidatedData = [
                'customer_leasing_id' => $leaseId,
                'customer_id' => $validated['customer_id'],
                'loan_no' => $lease->customer_leasing_loan_no ?: 'GENERATE_ON_SUBMIT',
                'loan_amount' => $loanAmount,
                'interest_amount' => $interestAmount,
                'total_loan_amount' => $grandTotalPayable,
                'installment_amount' => $installmentAmount,
                'disburse_amount' => $disburseAmount,
                'interest_rate' => $interestRate,
                'collection_duration' => $collectionPeriod,
                'first_collection_date' => $validated['first_collection_date'],
                'branch_id' => session('branch_id'),
                'created_by' => $userId,
                // Relations for Approval UI
                'vehicle_details' => $lease->vehicle,
                'guarantors' => $lease->guarantors,
                'pdc_security' => $lease->pdcSecurity,
                'cheque_details' => $lease->chequeDefine,
                'calculated_charges' => $calculatedCharges,
                'documents' => $leaseDocs
            ];

            // 4. Approval Check
            $companyData = user_data('company');
            $companyId = is_array($companyData) ? ($companyData['idCompany'] ?? 0) : 0;
            $approvalName = 'Loan Approval'; // Maintaining naming for compatibility
            $asipiyaSoftware = 'microfinance';

            $approvalResult = $this->accountCenterService->checkApprovalProcess($companyId, $approvalName, $asipiyaSoftware);
            // dd($approvalResult);
            $needsApproval = (isset($approvalResult['success']) && $approvalResult['success'] && !empty($approvalResult['approvalProcess']));

            if ($needsApproval) {
                // Submit for Universal Approval
                $approvalPayload = [
                    'companyId' => (int) $companyId,
                    'branchId' => (int) session('branch_id'),
                    'userId' => (int) $userId,
                    'asipiyaSoftware' => $asipiyaSoftware,
                    'approvalName' => $approvalName,
                    'description' => "Lease Application Submission: " . ($lease->customer_leasing_loan_no ?? 'Draft'),
                    'data' => $consolidatedData
                ];

                $response = $this->accountCenterService->submitApprovalRequest($approvalPayload);
                // dd($response);
                if (isset($response['success']) && $response['success']) {
                    $lease->update(['status' => 'Pending']);
                    return response()->json([
                        'success' => true,
                        'requiresApproval' => true,
                        'message' => 'Lease application submitted for approval.',
                        'data' => $response
                    ]);
                }


                return response()->json(['success' => false, 'message' => 'Approval submission failed: ' . ($response['message'] ?? 'Unknown error')], 500);
            }


            // 5. Direct Creation (If no approval needed)
            DB::beginTransaction();
            try {
                $lease->update(['status' => 'Pending']);

                // Update LeasingLoan details
                $lease->loan->update([
                    'loan_amount' => $loanAmount,
                    'interest_amount' => $interestAmount,
                    'total_loan_amount' => $grandTotalPayable,
                    'installment_amount' => $installmentAmount,
                    'disburse_amount' => $disburseAmount,
                    'capital_balance' => $loanAmount,
                    'interest_balance' => $interestAmount,
                    'total_loan_balance' => $grandTotalPayable,
                    'total_balance' => $grandTotalPayable,
                    'loan_status' => 'pending-disburse',
                    'updated_by' => $userId
                ]);

                DB::commit();
                return response()->json(['success' => true, 'message' => 'Lease created and ready for disbursement.']);
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error("Direct Lease Creation Failed: " . $e->getMessage());
                return response()->json(['success' => false, 'message' => 'Failed to finalize lease. .. ' . $e->getMessage()], 500);
            }

        } catch (\Exception $e) {
            Log::error("Lease Submission Error: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function update(UpdateIntroducersRequest $request, Introducers $introducer)
    {
        $data = $request->all();
        $data['status'] = $request->has('status') ? 1 : 0;
        $introducer->update($data);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Introducer updated successfully.']);
        }

        return redirect()->back()->with('success', 'Introducer updated successfully.');
    }

    public function destroy(Introducers $introducer)
    {
        $introducer->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Introducer deleted successfully.']);
        }

        return redirect()->back()->with('success', 'Introducer deleted successfully.');
    }

    public function drafts(Request $request)
    {
        if ($request->ajax()) {
            // ✨ Optimization: Select only the columns you actually need
            $query = \App\Models\CustomerLeasing::select([
                'id',
                'customer_id',
                'customer_leasing_loan_no',
                'status',
                'created_at'
            ])
                // ✨ Optimization: Select only necessary fields from the relationship
                ->with(['customer:id,first_name,last_name'])
                ->where('status', 'Draft')
                ->orderBy('id', 'desc');

            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                // 💡 TIP: If 'dateTime' is just a format change, consider doing it in JS 
                // on the frontend to save server CPU cycles.
                ->editColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('Y-m-d H:i') : '-';
                })
                ->addColumn('customer_name', function ($row) {
                    return $row->customer
                        ? ($row->customer->first_name . ' ' . $row->customer->last_name)
                        : 'N/A';
                })
                ->addColumn('status', function ($row) {
                    return '<span class="badge bg-warning text-dark">Draft</span>';
                })
                ->addColumn('action', function ($row) {
                    // ✨ Optimization: Use route() sparingly or pre-generate the base URL
                    $editUrl = route('finance-leases.create', ['id' => $row->id]);
                    return '<div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-info btn-sm rounded-pill me-1" onclick="viewDetails(' . $row->id . ')" title="View Details"><i class="ri-eye-line"></i> View</button>
                            <a href="' . $editUrl . '" class="btn btn-primary btn-sm rounded-pill" title="Edit"><i class="ri-edit-line"></i> Edit</a>
                        </div>';
                })
                ->rawColumns(['status', 'action'])
                // ✨ Optimization: Use filterColumn if you want to search by customer name
                ->filterColumn('customer_name', function ($query, $keyword) {
                    $query->whereHas('customer', function ($q) use ($keyword) {
                        $q->where('first_name', 'like', "%{$keyword}%")
                            ->orWhere('last_name', 'like', "%{$keyword}%");
                    });
                })
                ->make(true);
        }

        $data = $this->getLeaseFormData();
        return view('pages.FinanceLease.drafts', $data);
    }

    public function draftDetails($id)
    {
        $leasing = CustomerLeasing::with([
            'customer',
            'introducer',
            'loan.product',
            'guarantors.customer',
            'pdcSecurity.chequeDetails',
            'pdcSecurity.crBookDetails',
            'pdcSecurity.deedDetails',
            'chequeDefine.items',
            'crDocs.docs',
            'vehicle.images',
            'vehicle.vehicleType',
            'vehicle.vehicleMake',
            'vehicle.vehicleModel',
            'vehicle.supplier',
            'vehicle.insuranceCompany'
        ])->findOrFail($id);

        $v = $leasing->vehicle;
        $l = $leasing->loan;

        $data = [
            // ── Core ─────────────────────────────────────────────────
            'id'                        => $leasing->id,
            'customer_leasing_loan_no'  => $leasing->customer_leasing_loan_no,
            'status'                    => $leasing->status,

            // ── Customer ─────────────────────────────────────────────
            'customer_id'           => $leasing->customer_id,
            'customer_details'      => $leasing->customer ? [
                'name'           => $leasing->customer->full_name ?? ($leasing->customer->first_name . ' ' . $leasing->customer->last_name),
                'nic'            => $leasing->customer->new_nic ?? $leasing->customer->old_nic,
                'contact_number' => $leasing->customer->contact_no,
                'email'          => $leasing->customer->email,
                'address'        => $leasing->customer->address,
                'city'           => $leasing->customer->city,
                'customer_code'  => $leasing->customer->customer_code,
            ] : null,
            'associated_bank_account' => $leasing->associated_bank_account,

            // ── Introducer ────────────────────────────────────────────
            'introducer_id'  => $leasing->introducer_id,
            'introducers'    => $leasing->introducer ? [[
                'id'           => $leasing->introducer->id,
                'name'         => $leasing->introducer->name,
                'nic'          => $leasing->introducer->nic,
                'contact'      => $leasing->introducer->primary_contact,
                'address'      => $leasing->introducer->address,
                'relationship' => $leasing->introducer->introducer_type,
            ]] : [],

            // ── Vehicle (raw IDs for form population) ─────────────────
            'vehicle' => $v ? [
                'vehicle_type_id'       => $v->vehicle_type_id,
                'vehicle_make_id'       => $v->vehicle_make_id,
                'vehicle_model_id'      => $v->vehicle_model_id,
                'vehicle_status'        => $v->status,
                'engine_capacity'       => $v->engine_capacity,
                'chasis_no'             => $v->chasis_no,
                'yom'                   => $v->yom,
                'color'                 => $v->color,
                'usage'                 => $v->usage,
                'country_of_origin'     => $v->country_of_origin,
                'type_of_body'          => $v->type_of_body,
                'equipment'             => $v->equipment,
                'registered_year'       => $v->registered_year,
                'vehicle_no'            => $v->vehicle_no,
                'registered_date'       => $v->registered_date,
                'registration_status'   => $v->registration_status,
                'distance'              => $v->distance,
                'market_value'          => $v->market_value,
                'forced_sale_value'     => $v->forced_sale_value,
                'invoice_value'         => $v->invoice_value,
                'valuation_date'        => $v->valuation_date,
                'valutaion_company_id'  => $v->valutaion_company_id,
                'ltv'                   => $v->ltv,
                'supplier_id'           => $v->supplier_id,
                'supplier_rno'          => $v->supplier_rno,
                // Insurance (stored on vehicle)
                'insuarancee_company_id'  => $v->insuarancee_company_id,
                'insurance_amount'        => $v->insurance_amount,
                'insurance_premium'       => $v->insurance_premium,
                'insuarance_start_date'   => $v->insuarance_start_date,
                'insuarance_expiry_date'  => $v->insuarance_expiry_date,
                // Display names
                'vehicle_type_name'      => $v->vehicleType?->vehicle_type_name ?? '-',
                'vehicle_make_name'      => $v->vehicleMake?->vehicle_make_name ?? '-',
                'vehicle_model_name'     => $v->vehicleModel?->vehicle_model_name ?? '-',
                'supplier_name'          => $v->supplier?->name ?? '-',
                'insurer_name'           => $v->insuranceCompany?->company_name ?? '-',
            ] : null,

            // Vehicle Documents
            'vehicle_documents' => ($v && $v->images) ? $v->images->map(fn($img) => [
                'name' => ucwords(str_replace('_', ' ', $img->image_type)),
                'url'  => $img->image_url,
            ])->toArray() : [],

            // Insurance display fields (for read-only modal tab)
            'insurance_details' => $v ? [
                'insurer_name'           => $v->insuranceCompany?->company_name ?? '-',
                'insurance_premium'      => $v->insurance_premium ?? 0,
                'insurance_start_date'   => $v->insuarance_start_date ?? '-',
                'insurance_end_date'     => $v->insuarance_expiry_date ?? '-',
            ] : null,

            // ── Loan / Product ────────────────────────────────────────
            'loan' => $l ? [
                'product_id'            => $l->product_id,
                'product_item_id'       => $l->product_item_id,
                'product_name'          => $l->product?->product_name ?? '-',
                'loan_amount'           => $l->loan_amount,
                'interest_rate'         => $l->interest_rate,
                'loan_period'           => $l->loan_period,
                'installment_amount'    => $l->installment_amount,
                'first_collection_date' => $l->first_collection_date,
                'lending_officer_id'    => $l->lending_officer_id,
                'inspection_date'       => $l->inspection_date,
                'bank_id'               => $l->bank_id,
                'branch_id'             => $l->branch_id,
                'account_number'        => $l->account_number,
                // Display aliases used in view-only rendering
                'loan_amount_display'   => $l->loan_amount,
                'lease_period'          => $l->loan_period,
            ] : null,

            // ── Guarantors ────────────────────────────────────────────
            'guarantors' => $leasing->guarantors ? $leasing->guarantors->map(fn($g) => [
                'guarantor_index' => $g->guarantor_index,
                'customer_id'     => $g->customer_id,
                'type'            => $g->type,
                'name'            => $g->customer ? ($g->customer->full_name ?? ($g->customer->first_name . ' ' . $g->customer->last_name)) : 'N/A',
                'nic'             => $g->customer?->new_nic ?? $g->customer?->old_nic ?? '-',
                'contact_number'  => $g->customer?->contact_no ?? '-',
                'address'         => $g->customer?->address ?? '-',
                'relationship'    => $g->type,
            ])->toArray() : [],

            // ── PDC Security ──────────────────────────────────────────
            'pdc_security' => $leasing->pdcSecurity ? [
                'pdc_security_type' => $leasing->pdcSecurity->pdc_security_type,
                'referance_details' => $leasing->pdcSecurity->referance_details,
                'cheque_details'    => $leasing->pdcSecurity->chequeDetails ? $leasing->pdcSecurity->chequeDetails->map(fn($c) => [
                    'bank_id'      => $c->bank_id,
                    'cheque_date'  => $c->cheque_date,
                    'cheque_no'    => $c->cheque_no,
                    'cheque_status'=> $c->cheque_status,
                    'ownership'    => $c->ownership,
                    'bank_name'    => $c->bank_id,
                    'branch_name'  => $c->branch_id,
                    'amount'       => $c->amount,
                    'drawer_name'  => $c->drawer_name ?? null,
                ])->toArray() : [],
            ] : null,

            // ── Cheque Define ─────────────────────────────────────────
            'cheque_define' => $leasing->chequeDefine ? [
                'title'        => $leasing->chequeDefine->title,
                'total_amount' => $leasing->chequeDefine->total_amount,
                'cheque_count' => $leasing->chequeDefine->items?->count() ?? 0,
                'items'        => $leasing->chequeDefine->items ? $leasing->chequeDefine->items->map(fn($i) => [
                    'payee_name'     => $i->payee_name,
                    'nic_br_no'      => $i->nic_br_no,
                    'payment_amount' => $i->payment_amount,
                    'bank_name'      => $i->bank_name,
                    'branch_name'    => $i->branch_name,
                    'account_number' => $i->account_number,
                    'instructions'   => $i->instructions,
                ])->toArray() : [],
            ] : null,

            // ── CR & Docs ─────────────────────────────────────────────
            'cr_docs' => $leasing->crDocs ? [
                'duplicate_key'         => json_decode($leasing->crDocs->cr_document_metadata ?? '{}', true)['duplicate_key'] ?? 'No',
                'cr_document_metadata'  => $leasing->crDocs->cr_document_metadata,
                'docs'                  => $leasing->crDocs->docs ? $leasing->crDocs->docs->filter(fn($d) => !empty($d->path) && is_file(storage_path('app/public/' . $d->path)))->map(fn($d) => [
                    'name' => basename($d->path),
                    'url'  => asset('storage/' . $d->path),
                ])->values()->toArray() : [],
            ] : null,
        ];

        return response()->json([
            'success'      => true,
            'approvalName' => 'Loan Approval',
            'data'         => $data,
        ]);
    }

    public function saveCustomerData(SaveLeaseCustomerRequest $request)
    {
        $id = $request->id;
        $data = $request->except(['_token', 'id']);

        if ($id) {
            $leasing = CustomerLeasing::findOrFail($id);
            $leasing->update($data);
        } else {
            // Generate Lease No
            // $branchCode = DB::table('branches')->where('id', session('branch_id'))->value('branch_code') ?? 'BR000';
            $branchCode = 'BR000';
            $lastId = CustomerLeasing::max('id') ?? 0;
            $newNo = $branchCode . '-FL-' . str_pad($lastId + 1, 5, '0', STR_PAD_LEFT);

            $data['customer_leasing_loan_no'] = $newNo;
            $data['status'] = 'Draft';
            $leasing = CustomerLeasing::create($data);
        }

        return response()->json([
            'success' => true,
            'id' => $leasing->id,
            'loan_no' => $leasing->customer_leasing_loan_no,
            'url' => route('finance-leases.create', ['id' => $leasing->id])
        ]);
    }

    public function saveGuarantorData(SaveLeaseGuarantorRequest $request)
    {
        $data = $request->all();
        $data['customer_leasing_loan_id'] = $request->customer_leasing_id;

        $guarantor = LeasingGuarantor::updateOrCreate(
            [
                'customer_leasing_id' => $request->customer_leasing_id,
                'guarantor_index' => $request->guarantor_index
            ],
            $data
        );

        return response()->json([
            'success' => true,
            'data' => $guarantor
        ]);
    }

    public function saveIntroducerData(SaveLeaseIntroducerRequest $request)
    {
        // Update CustomerLeasing
        $leasing = CustomerLeasing::findOrFail($request->customer_leasing_id);
        $leasing->update(['introducer_id' => $request->introducer_id]);

        // If LeasingLoan exists, we can also update there if needed, 
        // but as per migration it's in CustomerLeasing.
        // If the user insisted on LeasingLoan, we'd need to add the column first.
        // For now, updating CustomerLeasing as it has the field.

        return response()->json([
            'success' => true,
            'message' => 'Introducer updated successfully'
        ]);
    }

    public function saveVehicleData(SaveLeaseVehicleRequest $request)
    {
        $data = $request->all();
        $data['customer_leasing_id'] = $request->customer_leasing_id;

        $vehicle = LeasingVehicle::updateOrCreate(
            ['customer_leasing_id' => $request->customer_leasing_id],
            $data
        );

        // Handle Image/Document Uploads
        $imageFields = [
            'front_side_photo',
            'back_side_photo',
            'left_side_photo',
            'right_side_photo',
            'upper_photo',
            'inside_photo',
            'chasis_no_file',
            'meter_reading_file',
            'valuation_report',
            'cr_copy',
            'deletion_copy',
            'revenue_license',
            'supplier_invoice'
        ];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $path = $file->store('leasing/vehicles/docs', 'public');

                \App\Models\LeasingVehicleHasDocumentImage::updateOrCreate(
                    [
                        'leasing_vehicle_id' => $vehicle->id,
                        'image_type' => $field
                    ],
                    ['image_url' => '/storage/' . $path]
                );
            }
        }

        return response()->json([
            'success' => true,
            'data' => $vehicle
        ]);
    }

    public function saveInsuranceData(SaveLeaseInsuranceRequest $request)
    {
        $vehicle = LeasingVehicle::where('customer_leasing_id', $request->customer_leasing_id)->first();

        if (!$vehicle) {
            return response()->json(['success' => false, 'message' => 'Vehicle data must be saved before insurance data.'], 400);
        }

        $vehicle->update([
            'insuarancee_company_id' => $request->insuarancee_company_id,
            'insurance_amount' => $request->insurance_amount,
            'insurance_premium' => $request->insurance_premium,
            'insuarance_start_date' => $request->insuarance_start_date,
            'insuarance_expiry_date' => $request->insuarance_expiry_date,
        ]);

        return response()->json([
            'success' => true,
            'data' => $vehicle
        ]);
    }

    public function saveProductData(SaveLeaseProductRequest $request)
    {
        try {
            // LeasingLoan uses leasing_vehicle_id as primary key but has customer_leasing_id as FK
            // We find the vehicle ID from LeasingVehicle
            $vehicle = LeasingVehicle::where('customer_leasing_id', $request->customer_leasing_id)->first();

            if (!$vehicle) {
                return response()->json(['success' => false, 'message' => 'Vehicle data must be saved before product data.'], 400);
            }

            $loan = LeasingLoan::updateOrCreate(
                ['leasing_vehicle_id' => $vehicle->id],
                [
                    'customer_leasing_id' => $request->customer_leasing_id,
                    'customer_id' => $request->customer_id,
                    'product_id' => $request->product_id,
                    'product_item_id' => $request->product_item_id,
                    'loan_period' => $request->period,
                    'interest_rate' => $request->interest_rate,
                    'loan_amount' => $request->facility_amount,
                    'total_loan_amount' => $request->final_facility_amount,
                    'interest_amount' => $request->total_interest_amount,
                    'installment_amount' => $request->installment,
                    'lending_officer_id' => $request->marketing_executive_id,
                    'inspection_date' => $request->inspection_date,
                    'first_collection_date' => $request->tcc_collection_date,
                    'branch_id' => $request->branch_id,
                    'bank_account_id' => $request->bank_id,
                    'loan_status' => 'Draft',
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]
            );

            return response()->json([
                'success' => true,
                'data' => $loan
            ]);
        } catch (\Exception $e) {
            // 📝 Log the error for debugging, but return JSON for the frontend
            \Log::error("Auto-save failed: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while saving. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null // Only show error details in dev mode 🛡️
            ], 500);
        }
    }

    public function savePdcSecurityData(SaveLeasePdcRequest $request)
    {
        DB::beginTransaction();
        try {
            $customerLeasingId = $request->customer_leasing_id;
            $type = $request->pdc_identification;

            $pdc = PdcSecurity::updateOrCreate(
                ['customer_leasing_loan_id' => $customerLeasingId],
                ['pdc_security_type' => $type]
            );

            // Clear existing details to prevent stale data when switching types
            PdcChequeDetail::where('pdc_security_id', $pdc->id)->delete();
            PdcCrBookDetail::where('pdc_security_id', $pdc->id)->delete();
            PdcDeedDetail::where('pdc_security_id', $pdc->id)->delete();

            if ($type === 'Cheque') {
                PdcChequeDetail::create([
                    'pdc_security_id' => $pdc->id,
                    'cheque_status' => $request->cheque_status,
                    'bank_id' => $request->pdc_bank_id,
                    'cheque_date' => $request->pdc_cheque_date,
                    'cheque_no' => $request->pdc_cheque_no,
                    'ownership' => $request->pdc_ownership,
                    'reference_details' => $request->pdc_reference_details,
                ]);
            } elseif ($type === 'CR Book') {
                PdcCrBookDetail::create([
                    'pdc_security_id' => $pdc->id,
                    'book_date' => $request->pdc_book_date,
                    'reference_details' => $request->pdc_reference_details,
                ]);
            } elseif ($type === 'Deed') {
                PdcDeedDetail::create([
                    'pdc_security_id' => $pdc->id,
                    'reference_details' => $request->pdc_reference_details,
                ]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'data' => $pdc->load(['chequeDetails', 'crBookDetails', 'deedDetails'])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function saveCrDocsData(SaveLeaseCrDocsRequest $request)
    {
        try {
            $customerLeasingId = $request->customer_leasing_id;

            // 1. Create/Update the Header Record
            $crDocHeader = CustomerLeasingLoanHasCrDoc::updateOrCreate(
                ['customer_leasing_loan_id' => $customerLeasingId],
                ['customer_leasing_loan_id' => $customerLeasingId]
            );

            // 2. Handle the Primary CR Document Upload
            if ($request->hasFile('cr_document_url')) {
                $file = $request->file('cr_document_url');

                // Location 1: Public Disk Storage
                $path = $file->store('leasing/cr_docs', 'public');
                $fullPath = '/storage/' . $path;

                // Location 2: Optimization & Base64 (Optional depending on sync needs, but following pattern)
                // We'll store the path in a new child record for this primary doc
                CrDocsHasDoc::updateOrCreate(
                    [
                        'customer_leasing_loan_has_cr_doc_id' => $crDocHeader->id,
                        'document_type' => 'Primary CR Document'
                    ],
                    [
                        'document_name' => 'Registration Certificate (CR)',
                        'document_url' => $fullPath,
                        'uploaded_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]
                );
            }

            // 3. Handle additional docs if provided via dynamic payload (if any)
            if ($request->has('docs') && is_array($request->docs)) {
                foreach ($request->docs as $doc) {
                    CrDocsHasDoc::updateOrCreate(
                        [
                            'customer_leasing_loan_has_cr_doc_id' => $crDocHeader->id,
                            'document_type' => $doc['document_type']
                        ],
                        [
                            'document_name' => $doc['document_name'],
                            'document_url' => $doc['document_url'] ?? null,
                            'uploaded_by' => Auth::id(),
                            'updated_by' => Auth::id(),
                        ]
                    );
                }
            }

            return response()->json([
                'success' => true,
                'data' => $crDocHeader->load('docs')
            ]);

        } catch (\Exception $e) {
            \Log::error("CR Document Save Failed: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function calculateLeasingSummary(\Illuminate\Http\Request $request)
    {
        $marketValue = (float) $request->input('market_value', 0);
        $ltv = (float) $request->input('ltv', 0);          // LTV %
        $interestRate = (float) $request->input('interest_rate', 0);
        $period = (float) $request->input('period', 0);        // Months
        $productId = $request->input('product_id');
        $itemId = $request->input('product_item_id');

        // Step 1: Derive facility amount from market value and LTV ratio
        $facilityAmount = $ltv > 0 ? round($marketValue * ($ltv / 100), 2) : 0;

        if ($facilityAmount <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient inputs — please check Market Value and LTV.',
                'facility_amount' => '0.00',
                'interest' => '0.00',
                'installment' => '0.00',
                'total_payable' => '0.00',
                'disbursement_charges' => '0.00',
                'first_inst_charges' => '0.00',
                'per_inst_charges' => '0.00',
                'net_disbursement' => '0.00',
            ]);
        }

        // Step 2: Unit-day normalization (same map as CustomerLoan)
        $product = Product::with('additional_charges')->find($productId);

        $unitDays = [
            'days' => 1,
            'per_day' => 1,
            'per_days' => 1,
            'weeks' => 7.5,
            'per_week' => 7.5,
            'months' => 30,
            'per_month' => 30,
            'per_months' => 30,
            'year' => 360,
            'per_year' => 360,
        ];

        $loanUnitDays = $unitDays[$product?->loan_period_type ?? 'months'] ?? 30;
        $interestUnitDays = $unitDays[$product?->interest_period_type ?? 'per_month'] ?? 30;
        $totalInterestRate = $interestRate * ($loanUnitDays / $interestUnitDays);

        // Step 3: Interest calculation
        $isReducing = $product && in_array($product->interest_method, ['Reducing Balance', 'reducing_balance']);

        if ($isReducing && $period > 0) {
            $periodicRate = ($totalInterestRate / 100); // rate per period (assuming monthly for leasing context)
            $n = $period;
            if ($periodicRate > 0) {
                $emi = ($facilityAmount * $periodicRate * pow(1 + $periodicRate, $n)) / (pow(1 + $periodicRate, $n) - 1);
            } else {
                $emi = $facilityAmount / $n;
            }
            $interestAmount = round(($emi * $n) - $facilityAmount, 2);
            $installment = round($emi, 2);
        } else {
            // Flat rate
            $interestAmount = round($facilityAmount * ($totalInterestRate / 100) * $period, 2);
            $installment = $period > 0 ? round(($facilityAmount + $interestAmount) / $period, 2) : 0;
        }

        $totalPayable = round($facilityAmount + $interestAmount, 2);

        // Step 4: Dynamically calculate charges if not passed, or use passed values
        // To be safe and consistent with "used to calculate capital/interest", we re-calculate here
        $disbursementCharges = 0;
        $firstInstCharges = 0;
        $perInstCharges = 0;

        if ($product && $product->additional_charges) {
            foreach ($product->additional_charges as $charge) {
                $val = (float) $charge->value;
                $amt = ((strtolower($charge->value_type) === 'percentage') ? ($facilityAmount * ($val / 100)) : $val);
                $dtype = strtolower($charge->deduction_type);

                if (str_contains($dtype, 'disbursement')) {
                    $disbursementCharges += $amt;
                } elseif (str_contains($dtype, 'first') && str_contains($dtype, 'installment')) {
                    $firstInstCharges += $amt;
                } elseif (str_contains($dtype, 'installment')) {
                    $perInstCharges += $amt;
                }
            }
        }

        // Adjust installment to include per-installment charges
        $installmentWithCharges = round($installment + $perInstCharges, 2);

        // Compute net disbursement (facility amount minus disbursement deductions)
        $netDisbursement = round($facilityAmount - $disbursementCharges, 2);

        return response()->json([
            'success' => true,
            'facility_amount' => number_format($facilityAmount, 2, '.', ''),
            'interest' => number_format($interestAmount, 2, '.', ''),
            'installment' => number_format($installmentWithCharges, 2, '.', ''),
            'total_payable' => number_format($totalPayable, 2, '.', ''),
            'disbursement_charges' => number_format($disbursementCharges, 2, '.', ''),
            'first_inst_charges' => number_format($firstInstCharges, 2, '.', ''),
            'per_inst_charges' => number_format($perInstCharges, 2, '.', ''),
            'net_disbursement' => number_format($netDisbursement, 2, '.', ''),
        ]);
    }

    public function generateLeasingSchedule(\Illuminate\Http\Request $request)
    {
        try {
            $facilityAmount = (float) $request->input('facility_amount', 0);
            $interestRate = (float) $request->input('interest_rate', 0);
            $period = (int) $request->input('period', 0);
            $startDateStr = $request->input('first_collection_date');
            $productId = (int) $request->input('product_id', 0);
            $productItemId = $request->input('product_item_id') ? (int) $request->input('product_item_id') : null;

            if ($facilityAmount <= 0 || $interestRate <= 0 || $period <= 0) {
                return response()->json(['success' => false, 'message' => 'Please fill Facility Amount, Interest Rate and Period.'], 422);
            }

            $service = app(LoanScheduleService::class);

            // In leasing: loan_period = period (months), collection_period = period (installments)
            $schedule = $service->generate(
                $facilityAmount,
                $interestRate,
                $period,
                $period,
                $startDateStr,
                $productId,
                $productItemId
            );

            // Strip savings — leasing does not account for savings
            foreach ($schedule as &$row) {
                $saving = (float) ($row['saving'] ?? 0);
                if ($saving > 0) {
                    $row['total_due'] = number_format((float) $row['total_due'] - $saving, 2, '.', '');
                }
                $row['saving'] = '0.00';
            }
            unset($row);

            return response()->json(['success' => true, 'schedule' => $schedule]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    public function saveChequeData(SaveLeaseChequeRequest $request)
    {
        // Upsert the header record
        $chequeDefine = LeasingChequeDefine::updateOrCreate(
            ['customer_leasing_id' => $request->customer_leasing_id],
            [
                'title' => $request->title,
                'total_amount' => $request->total_amount,
                'balance_amount' => $request->balance_amount,
            ]
        );

        // Replace all existing items with the new set
        LeasingChequeDefineItem::where('leasing_cheque_define_id', $chequeDefine->id)->delete();

        if ($request->has('items') && is_array($request->items)) {
            foreach ($request->items as $item) {
                LeasingChequeDefineItem::create([
                    'leasing_cheque_define_id' => $chequeDefine->id,
                    'payee_name' => $item['payee_name'] ?? null,
                    'nic_br_no' => $item['nic_br_no'] ?? null,
                    'instructions' => $item['instructions'] ?? null,
                    'payment_amount' => $item['payment_amount'] ?? null,
                    'bank_name' => $item['bank_name'] ?? null,
                    'branch_name' => $item['branch_name'] ?? null,
                    'account_number' => $item['account_number'] ?? null,
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'data' => $chequeDefine->load('items'),
        ]);
    }

    /**
     * Helper to optimize image and convert to Base64
     * Ported from CustomerLoanController for consistency
     */
    private function optimizeAndToBase64($file)
    {
        try {
            $path = $file->getRealPath();
            $mime = $file->getMimeType();

            // Create image resource based on mime type
            if ($mime === 'image/jpeg' || $mime === 'image/jpg') {
                $image = imagecreatefromjpeg($path);
            } elseif ($mime === 'image/png') {
                $image = imagecreatefrompng($path);
            } else {
                // If not an image (e.g. PDF), just return base64 of original content
                return base64_encode(file_get_contents($path));
            }

            if (!$image)
                return base64_encode(file_get_contents($path));

            // Resize if width > 1024
            $width = imagesx($image);
            $height = imagesy($image);
            $maxWidth = 1024;

            if ($width > $maxWidth) {
                $newWidth = $maxWidth;
                $newHeight = intval($height * ($maxWidth / $width));
                $newImage = imagecreatetruecolor($newWidth, $newHeight);

                // Preserve transparency for PNG
                if ($mime === 'image/png') {
                    imagealphablending($newImage, false);
                    imagesavealpha($newImage, true);
                }

                imagecopyresampled($newImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                imagedestroy($image);
                $image = $newImage;
            }

            // Capture output buffer
            ob_start();
            if ($mime === 'image/png') {
                imagepng($image);
            } else {
                imagejpeg($image, null, 75); // 75% Quality
            }
            $data = ob_get_clean();
            imagedestroy($image);

            return base64_encode($data);
        } catch (\Exception $e) {
            \Log::warning("Image optimization failed: " . $e->getMessage());
            return base64_encode(file_get_contents($file->getRealPath()));
        }
    }

    /**
     * Display a listing of active loans specifically.
     */
    public function activeLoansIndex(\Illuminate\Http\Request $request)
    {
        // Re-use the data fetching from index, but render the new ActiveLoan view.
        if ($request->ajax()) {
            return $this->index($request);
        }

        $isHeadOffice = session('head_branch') == session('branch_id');
        $branches = \Illuminate\Support\Facades\Cache::get('all_branches', []);
        $branchMap = collect($branches)->pluck('Name', 'idBranch')->toArray();

        $branches = [];
        if ($isHeadOffice) {
            $branches = \Illuminate\Support\Facades\Cache::get('all_branches', []);
            $routes = Route::all();
        } else {
            $routes = Route::where('branch_id', session('branch_id'))->get();
        }

        return view('pages.Loans.ActiveLoan', compact('routes', 'branches', 'isHeadOffice', 'branchMap'));
    }

    public function activeloanslist(\Illuminate\Http\Request $request)
    {
        if ($request->ajax()) {
            $branch_id = session('branch_id');
            $isHeadOffice = session('head_branch') == $branch_id;

            $query = CustomerLeasing::with(['customer', 'loan.route']);


            // Filter by Business Logic within the loan relationship
            // dd($isHeadOffice, $branch_id, $request->branch_id);

            if ($isHeadOffice && $request->filled('branch_id')) {
                $query->where('branch_id', $request->branch_id);
            } elseif (!$isHeadOffice) {
                $query->where('branch_id', $branch_id);
            }

            $query->whereHas('loan', function($q) use ($request, $branch_id, $isHeadOffice) {
                

                // Filter by Status
                if ($request->filled('loan_status')) {
                    $q->where('loan_status', $request->loan_status);
                } else {
                    $q->whereIn('status', ['Active', 'SETTLED', 'WRITE_OFF', 'Draft']);
                }

                // Filter by Date Range
                // if ($request->filled('date_range')) {
                //     $dates = explode(' to ', $request->date_range);
                //     if (count($dates) == 2) {
                //         $startDate = trim($dates[0]);
                //         $endDate = trim($dates[1]);
                //         $q->whereBetween('created_date_time', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
                //     }
                // }
            });
                        // dd($query->get(),$branch_id,$request);


            // Filter by Customer
            if ($request->filled('customer_id')) {
                $query->where('customer_id', $request->customer_id);
            }

            $branches = \Illuminate\Support\Facades\Cache::get('all_branches', []);
            $branchMap = collect($branches)->pluck('Name', 'idBranch')->toArray();

            return \Yajra\DataTables\Facades\DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('loan_no', function ($row) {
                    // Holding View implementation for later as requested
                    return '<a href="javascript:void(0)" class="text-primary fw-bold">#' . $row->customer_leasing_loan_no . '</a>';
                })
                ->addColumn('customer_name', function ($row) {
                    return ($row->customer->first_name ?? '') . ' ' . ($row->customer->last_name ?? '');
                })
                ->addColumn('route_name', function ($row) {
                    return $row->loan->route->route_name ?? '-';
                })
                ->addColumn('branch_name', function ($row) use ($branchMap) {
                    $bid = $row->loan->branch_id ?? 0;
                    return $branchMap[$bid] ?? 'Branch: ' . $bid;
                })
                ->editColumn('loan_amount', function ($row) {
                    return number_format($row->loan->loan_amount ?? 0, 2);
                })
                ->editColumn('total_balance', function ($row) {
                    return number_format($row->loan->total_balance ?? 0, 2);
                })
                ->editColumn('loan_status', function ($row) {
                    $status = strtoupper($row->loan->loan_status ?? $row->status);
                    $badgeClass = 'bg-secondary';
                    if ($status == 'ACTIVE') $badgeClass = 'bg-success';
                    elseif ($status == 'SETTLED') $badgeClass = 'bg-info';
                    elseif ($status == 'WRITE_OFF') $badgeClass = 'bg-danger';
                    elseif ($status == 'ARREARS') $badgeClass = 'bg-warning text-dark';

                    return '<span class="badge ' . $badgeClass . '">' . $status . '</span>';
                })
                ->editColumn('created_date_time', function ($row) {
                    $dt = $row->loan->created_date_time ?? $row->created_at;
                    return $dt ? \Carbon\Carbon::parse($dt)->format('Y-m-d') : '-';
                })
                ->addColumn('action', function ($row) {
                    $btn = '<div class="d-flex gap-2 justify-content-center">';
                    // Holding View implementation for later as requested
                    $btn .= '<a href="javascript:void(0)" class="btn btn-light btn-action-pill btn-sm border shadow-sm fw-bold px-3"><i class="ri-eye-line me-1"></i> View</a>';

                    // Comment Button
                    $btn .= '<button type="button" class="btn btn-warning btn-action-pill btn-sm shadow-sm fw-bold px-3 btn-comment" data-id="' . $row->id . '" data-loan-no="' . $row->customer_leasing_loan_no . '"><i class="ri-chat-3-line me-1"></i> Comment</button>';

                    $status = strtoupper($row->loan->loan_status ?? $row->status);
                    if ($status === 'ACTIVE') {
                        // Charge Button
                        $btn .= '<button type="button" class="btn btn-danger btn-action-pill btn-sm shadow-sm fw-bold px-3 btn-charge" data-id="' . $row->id . '" data-loan-no="' . $row->customer_leasing_loan_no . '"><i class="ri-money-dollar-circle-line me-1"></i> Charge</button>';
                    }
                    $btn .= '</div>';
                    return $btn;
                })
                ->filterColumn('customer_name', function ($query, $keyword) {
                    $query->whereHas('customer', function ($q) use ($keyword) {
                        $q->whereRaw("CONCAT(first_name, ' ', last_name) like ?", ["%{$keyword}%"]);
                    });
                })
                ->orderColumn('loan_no', 'customer_leasing_loan_no $1')
                ->orderColumn('customer_name', function ($query, $order) {
                    $query->orderBy(\App\Models\Customer::selectRaw("CONCAT(first_name, ' ', last_name)")
                        ->whereColumn('id', 'customer_leasing.customer_id')
                        ->limit(1), $order);
                })
                ->orderColumn('loan_amount', function ($query, $order) {
                    $query->orderBy(\App\Models\LeasingLoan::select('loan_amount')
                        ->whereColumn('customer_leasing_id', 'customer_leasing.id')
                        ->limit(1), $order);
                })
                ->orderColumn('total_balance', function ($query, $order) {
                    $query->orderBy(\App\Models\LeasingLoan::select('total_balance')
                        ->whereColumn('customer_leasing_id', 'customer_leasing.id')
                        ->limit(1), $order);
                })
                ->orderColumn('loan_status', function ($query, $order) {
                    $query->orderBy(\App\Models\LeasingLoan::select('loan_status')
                        ->whereColumn('customer_leasing_id', 'customer_leasing.id')
                        ->limit(1), $order);
                })
                ->orderColumn('created_date_time', function ($query, $order) {
                    $query->orderBy(\App\Models\LeasingLoan::select('created_date_time')
                        ->whereColumn('customer_leasing_id', 'customer_leasing.id')
                        ->limit(1), $order);
                })
                ->rawColumns(['loan_no', 'loan_status', 'action'])
                ->make(true);
        }

        $isHeadOffice = session('head_branch') == session('branch_id');
        $branches = \Illuminate\Support\Facades\Cache::get('all_branches', []);
        $branchMap = collect($branches)->pluck('Name', 'idBranch')->toArray();

        if ($isHeadOffice) {
            $routes = Route::all();
        } else {
            $routes = Route::where('branch_id', session('branch_id'))->get();
        }

        $disbursementCharges = DisbursementChargesCategories::all();
        return view('pages.Loans.LoanList', compact('routes', 'disbursementCharges', 'branches', 'isHeadOffice', 'branchMap'));
    }


}
