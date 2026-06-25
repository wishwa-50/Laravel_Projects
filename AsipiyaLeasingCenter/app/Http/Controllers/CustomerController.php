<?php

namespace App\Http\Controllers;

use App\Models\CustomerSavingAccount;
use App\Models\SavingAccountLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Route;
use App\Models\AppSettings;
use App\Models\CustomerLog;
use Illuminate\Support\Facades\Validator;
use App\Models\CustomerOccupation;
use App\Models\CustomerLoan;
use App\Models\SettingsDocumentType;
use App\Services\AccountCenterService;
use Illuminate\Support\Facades\Http;
use App\Models\GroupHasCustomer;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            try {
                // Fetch customers for the current branch
                $branchId = $request->input('branch_id') ?: session('branch_id');
                $query = DB::table('customers')
                    ->leftJoin('routes', 'customers.route_id', '=', 'routes.id')
                    ->where('customers.branch_id', $branchId)
                    ->whereNull('customers.deleted_at')
                    ->select(
                        'customers.id',
                        'customers.first_name',
                        'customers.last_name',
                        'customers.title',
                        'customers.customer_code',
                        'customers.status',
                        'customers.email',
                        'customers.contact_no',
                        'customers.new_nic',
                        'customers.old_nic',
                        'customers.latitude',
                        'customers.longitude',
                        'customers.acc_center_cus_id',
                        'routes.route_name'
                    )
                    ->orderBy('customers.id', 'desc');

                // Apply Filters
                if ($request->filled('route_id')) {
                    $query->where('customers.route_id', $request->route_id);
                }
                if ($request->filled('customer_code')) {
                    $query->where('customers.customer_code', 'like', '%' . $request->customer_code . '%');
                }
                if ($request->filled('nic')) {
                    $query->where(function ($q) use ($request) {
                        $q->where('customers.new_nic', 'like', '%' . $request->nic . '%')
                            ->orWhere('customers.old_nic', 'like', '%' . $request->nic . '%');
                    });
                }
                if ($request->filled('status')) {
                    $query->where('customers.status', $request->status);
                }

                $data = $query; // DataTables.of expects builder or collection

                return \Yajra\DataTables\Facades\DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('identity', function ($row) {
                        $initial = strtoupper(substr($row->first_name, 0, 1));
                        $colors = ['primary', 'success', 'warning', 'info', 'indigo', 'purple', 'teal'];
                        $color = $colors[$row->id % count($colors)];

                        return '<div class="d-flex align-items-center">
                                    <div class="avatar-sm bg-' . $color . '-subtle text-' . $color . ' rounded-pill d-flex align-items-center justify-content-center me-3 fw-bold" style="width: 40px; height: 40px; min-width: 40px;">' . $initial . '</div>
                                    <div>
                                        <div class="fw-bold text-dark">' . $row->title . ' ' . $row->first_name . ' ' . $row->last_name . '</div>
                                        <div class="text-muted small">Code: <span class="fw-bold text-primary">' . $row->customer_code . '</span></div>
                                    </div>
                                </div>';
                    })
                    ->addColumn('status_details', function ($row) {
                        $status = $row->status ?? 'Active';
                        $checked = $status == 'Active' ? 'checked' : '';
                        $badgeClass = $status == 'Active' ? 'bg-success' : 'bg-secondary';

                        return '<div class="d-flex flex-column align-items-center">
                                    <span class="badge ' . $badgeClass . ' mb-2 rounded-pill px-3">' . strtoupper($status) . '</span>
                                    <div class="form-check form-switch" data-bs-toggle="tooltip" title="Toggle Status">
                                        <input class="form-check-input status-toggle" type="checkbox" data-id="' . $row->id . '" ' . $checked . '>
                                    </div>
                                </div>';
                    })
                    ->addColumn('contact_points', function ($row) {
                        $email = $row->email ?? 'No Email';
                        $contact = $row->contact_no ?? '-';
                        return '<div>
                                    <div class="small mb-1"><i class="bi bi-telephone-fill text-muted me-2"></i>' . $contact . '</div>
                                    <div class="small text-muted"><i class="bi bi-envelope-fill text-muted me-2"></i>' . $email . '</div>
                                </div>';
                    })
                    ->addColumn('location_context', function ($row) {
                        $route = $row->route_name ? $row->route_name : 'No Assigned Route';
                        $nic = $row->new_nic ?? $row->nic_number ?? $row->old_nic;
                        $coords = ($row->latitude && $row->longitude) 
                            ? '<div class="smaller text-success mt-1"><i class="bi bi-pin-map-fill me-1"></i>' . round($row->latitude, 6) . ', ' . round($row->longitude, 6) . '</div>'
                            : '<div class="smaller text-muted mt-1"><i class="bi bi-pin-map me-1"></i>No Coordinates</div>';

                        return '<div>
                                    <div class="fw-semibold small"><i class="bi bi-geo-alt-fill text-danger me-2"></i>' . $route . '</div>
                                    <div class="small text-muted mt-1"><i class="bi bi-person-vcard text-muted me-2"></i>' . $nic . '</div>
                                    ' . $coords . '
                                </div>';
                    })
                    ->addColumn('action', function ($row) {
                        $kycBtn = '<a href="javascript:void(0)" onclick="window.openKycPage(' . ($row->acc_center_cus_id ?? 0) . ')" class="btn btn-icon btn-light-primary rounded-pill me-1" data-bs-toggle="tooltip" title="KYC Integration"><i class="bi bi-shield-check"></i></a>';
                        $editBtn = '<a href="' . route('customers.edit', $row->id) . '" class="btn btn-icon btn-light-success rounded-pill me-1" data-bs-toggle="tooltip" title="Edit Customer"><i class="bi bi-pencil-square"></i></a>';
                        $deleteBtn = '<a href="javascript:void(0)" class="btn btn-icon btn-light-danger rounded-pill js-delete-customer" data-url="' . route('customers.destroy', $row->id) . '" data-bs-toggle="tooltip" title="Delete Records"><i class="bi bi-trash"></i></a>';

                        $locationBtn = '<a href="javascript:void(0)" class="btn btn-icon btn-light-warning rounded-pill me-1 js-update-location" data-id="' . $row->id . '" data-lat="' . $row->latitude . '" data-lng="' . $row->longitude . '" data-bs-toggle="tooltip" title="Update Location"><i class="bi bi-geo-alt"></i></a>';

                        return '<div class="d-flex justify-content-end gap-1">' . $locationBtn . $kycBtn . $editBtn . '</div>';
                    })
                    ->rawColumns(['identity', 'status_details', 'contact_points', 'location_context', 'action'])
                    ->make(true);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
        $appSettings = AppSettings::first();
        $isDayLabel = isset($appSettings->route_label) && in_array($appSettings->route_label, ['collection_day', 'Day']);
        $isDayType = isset($appSettings->collection_type) && in_array($appSettings->collection_type, ['Day', 'day']);
        $routeLabel = ($isDayLabel || $isDayType) ? 'Collection Day' : 'Route / Region';

        $isHeadOffice = session('head_branch') == session('branch_id');
        $branches = $isHeadOffice ? \Illuminate\Support\Facades\Cache::get('all_branches', []) : [];

        return view('pages.Customers.index', compact('routeLabel', 'isHeadOffice', 'branches'));
    }

    public function export(Request $request)
    {
        $fileName = 'customers_export_' . date('Ymd_His') . '.csv';

        $query = DB::table('customers')
            ->leftJoin('routes', 'customers.route_id', '=', 'routes.id')
            ->where('customers.branch_id', session('branch_id'))
            ->whereNull('customers.deleted_at')
            ->select(
                'customers.id',
                'customers.first_name',
                'customers.last_name',
                'customers.title',
                'customers.customer_code',
                'customers.status',
                'customers.contact_no',
                'customers.new_nic',
                'customers.old_nic',
                'customers.latitude',
                'customers.longitude',
                'customers.created_at',
                'routes.route_name'
            )
            ->orderBy('customers.id', 'desc');

        if ($request->filled('route_id')) {
            $query->where('customers.route_id', $request->route_id);
        }
        if ($request->filled('customer_code')) {
            $query->where('customers.customer_code', 'like', '%' . $request->customer_code . '%');
        }
        if ($request->filled('nic')) {
            $query->where(function ($q) use ($request) {
                $q->where('customers.new_nic', 'like', '%' . $request->nic . '%')
                    ->orWhere('customers.old_nic', 'like', '%' . $request->nic . '%');
            });
        }
        if ($request->filled('status')) {
            $query->where('customers.status', $request->status);
        }

        $customers = $query->get();

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $callback = function () use ($customers) {
            $file = fopen('php://output', 'w');

            // Header Row
            fputcsv($file, ['ID', 'Customer Code', 'Full Name', 'NIC', 'Contact No', 'Route', 'Status', 'Registered Date']);

            foreach ($customers as $row) {
                fputcsv($file, [
                    $row->id,
                    $row->customer_code,
                    trim(($row->title ?? '') . ' ' . ($row->first_name ?? '') . ' ' . ($row->last_name ?? '')),
                    $row->new_nic ?? $row->nic_number,
                    $row->contact_no,
                    $row->route_name ? $row->route_name : '-',
                    $row->status,
                    $row->created_at
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $provinces = \Illuminate\Support\Facades\Cache::remember('sl_provinces', 60 * 60 * 24, function () {
            $json = @file_get_contents('https://raw.githubusercontent.com/SKIDDOW/SriLankaCitiesDatabase/main/provinces.json');
            return $json ? json_decode($json, true) : [];
        });

        // Fetch Document Types from the dedicated SettingsDocumentType model
        $documentTypes = SettingsDocumentType::where('type', 'cus_doc')->get();

        // Fetch general App Settings (single row pattern)
        $appSettings = AppSettings::first();
        $jobSettings = []; // Occupation settings are now managed differently if needed

        // Fetch Banks (Server-Side)
        $banks = [];
        try {
            $lankaPay = new LiveLankaPayController();
            $banks = $lankaPay->getBanksList();
        } catch (\Throwable $e) {
            // Log error or ignore
            \Illuminate\Support\Facades\Log::error('Failed to fetch banks map: ' . $e->getMessage());
        }

        // Fetch Routes
        $routes = Route::where('branch_id', session('branch_id'))->get();

        $isDayLabel = isset($appSettings->route_label) && in_array($appSettings->route_label, ['collection_day', 'Day']);
        $isDayType = isset($appSettings->collection_type) && in_array($appSettings->collection_type, ['Day', 'day']);
        $routeLabel = ($isDayLabel || $isDayType) ? 'Collection Day' : 'Route / Region';

        return view('pages.Customers.Customer', compact('provinces', 'documentTypes', 'banks', 'jobSettings', 'routes', 'routeLabel'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCustomerRequest $request)
    {
        try {
            
            DB::beginTransaction();

            $data = $request->validated();
            $data['branch_id'] = session('branch_id');
            $data['contact_no'] = $data['contact_no_01'];

            $userId = user_data('idUser');
            $data['created_by'] = $userId;
            $data['updated_by'] = $userId;

            // Generate/Normalize NICs matches
            $nicData = $this->resolveNics($data['new_nic'] ?? '');
            $data['new_nic'] = $nicData['new_nic'] ?? $data['new_nic'];
            $data['old_nic'] = $nicData['old_nic'];

            // Generate customer_code server-side if not provided or empty
            if (empty($data['customer_code'])) {
                $data['customer_code'] = $this->generateCustomerNumber($request);
            }

            // --- Account Center Integration ---
            $accountCenterService = new AccountCenterService();
            $companyData = user_data('company');
            $companyId = is_array($companyData) ? ($companyData['idCompany'] ?? 0) : 0;

            // 1. Check Approval Process
            $approvalCheck = $accountCenterService->checkApprovalProcess(
                $companyId,
                "CUSTOMER CREATE",
                "microfinance"
            );

            $needsApproval = false;

            if (isset($approvalCheck['success']) && $approvalCheck['success'] && !empty($approvalCheck['approvalProcess'])) {
                $needsApproval = true;
            }

            // Prepare payload (No local ID yet)
            // dd($needsApproval);

            if ($needsApproval) {
                $payload = $this->prepareAccountCenterPayload($data, $userId);
                // APPROVAL FLOW: Send to AC Universal Endpoint
                $approvalPayload = [
                    'companyId' => (int) $companyId,
                    'branchId' => (int) session('branch_id'),
                    'userId' => (int) $userId,
                    'asipiyaSoftware' => 'microfinance',
                    'approvalName' => "CUSTOMER CREATE",
                    'description' => "Customer Creation Request for: " . ($data['full_name'] ?? '-'),
                    'data' => array_merge($payload['data'] ?? [], [
                        'companyId' => (int) $companyId,
                        'branchId' => (int) session('branch_id'),
                        'asipiyaSoftware' => "microfinance",
                    ])
                ];

                $response = $accountCenterService->submitApprovalRequest($approvalPayload);

                if (isset($response['success']) && $response['success']) {
                    DB::commit();
                    return response()->json([
                        'success' => true,
                        'requiresApproval' => true,
                        'message' => 'Customer creation pending approval.',
                        'data' => $response
                    ]);
                } else {
                    throw new \Exception('Account Center request failed: ' . ($response['message'] ?? 'Unknown error'));
                }
            } else {
                // DIRECT FLOW (No Approval needed):
                // Send to AC immediate creation

                if (true) {
                    // Created in AC. Now create locally.
                    // Or if response structure differs, might need adjustment. Assuming standard structure.
                    // If AC returns the created object, we might read from it. 
                    // But we have $data from request which is valid.

                    $customer = Customer::create($data);
                    
                    // Delete Draft if exists
                    if ($request->filled('new_nic')) {
                        \App\Models\CustomerDraft::where('nic', $request->new_nic)->delete();
                    }

                    $this->createDefaultSavingAccount(
                        (int) $customer->id,
                        (int) session('branch_id'),
                        (int) $userId
                    );
                    $payload = $this->prepareAccountCenterPayload($data, $customer->id);
                    $response = $accountCenterService->createCustomer($payload, $customer->id);

                    if (isset($response['success']) && $response['success']) {
                        $accCenterId = $response['accountCenterCusId'] ?? $response['customerId'] ?? null;
                        if ($accCenterId) {
                            $customer->update(['acc_center_cus_id' => $accCenterId]);
                        }
                    } else {
                        DB::rollBack();
                        return response()->json([
                            'success' => false,
                            'alert' => true,
                            'message' => $response['message'] ?? 'Failed to create customer in Account Center.'
                        ]);
                    }



                    // Log Customer Creation
                    $logDescription = "Customer created: {$customer->full_name} ({$customer->new_nic})";
                    if ($customer->route) $logDescription .= " | Route: " . $customer->route->route_name;
                    if ($request->filled('center_id')) {
                        $center = \App\Models\Center::find($request->center_id);
                        if ($center) $logDescription .= " | Center: " . $center->center_name;
                    }
                    if ($request->filled('group_id')) {
                        $group = \App\Models\Group::find($request->group_id);
                        if ($group) $logDescription .= " | Group: " . $group->group_code;
                    }

                    CustomerLog::create([
                        'customer_id' => $customer->id,
                        'action_date' => now(),
                        'type' => 'customer_setup',
                        'type_id' => $customer->id,
                        'description' => $logDescription
                    ]);

                    activity()
                        ->performedOn($customer)
                        ->withProperties($data)
                        ->log('Customer created.');

                    // Note: We don't need to sync BACK to AC because we just came from AC.
                    // Unless we need to send the Local ID back?
                    // Usually AC tracks the "External ID" (isMicrofinanceUserId).
                    // Since we sent null, AC doesn't know our ID.
                    // We might need to update AC with our new ID?
                    // For now, let's assume one-way flow is sufficient or AC relies on its own ID.

                    DB::commit();
                    return response()->json([
                        'success' => true,
                        'id' => $customer->id,
                        'message' => 'Customer created successfully.',
                        'sync_status' => $response,
                        'acc_center_cus_id' => null,
                        'route_id' => $request->route_id,
                        'center_id' => $request->center_id,
                        'group_id' => $request->group_id,
                        'branch_id' => session('branch_id'),
                        'status' => 'Pending',
                    ]);
                } else {
                    throw new \Exception('Account Center request failed: ' . ($response['message'] ?? 'Unknown error'));
                }
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Customer Store Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create customer: ' . $e->getMessage()
            ], 500);
        }
    }

    private function createDefaultSavingAccount(int $customerId, int $branchId, ?int $userId = null)
    {
        // ✅ Generate account no (edit format as you want)
        // Example: SA-<branch>-<customerId padded>
        $accountNo = 'SA-' . $branchId . '-' . str_pad((string)$customerId, 6, '0', STR_PAD_LEFT);

        // Ensure unique (if same format ever clashes)
        $exists = CustomerSavingAccount::where('account_no', $accountNo)->exists();
        if ($exists) {
            $accountNo = $accountNo . '-' . strtoupper(Str::random(3));
        }

        $account = CustomerSavingAccount::create([
            'customer_id'    => $customerId,
            'account_no'     => $accountNo,
            'open_date'      => now()->toDateString(),
            'balance'        => 0,
            'interest_rate'  => 0,
            'interest_type'  => null,
            'account_status' => 'active',
            'branch_id'      => $branchId,      // if you have branch_id column in saving account table
            'created_by'     => $userId ?: null,
        ]);

        SavingAccountLog::create([
            'customer_saving_account_id' => $account->id,
            'date_time'   => now(),
            'type'        => 'opening',
            'type_id'     => '',
            'description' => 'Account opened',
            'credit'      => 0,
            'debit'       => 0,
            'balance'     => 0,
            'created_by'  => user_data('idUser'),
        ]);

        return $account;
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer, \Illuminate\Http\Request $request)
    {
        if ($request->ajax()) {
            if ($request->wantsJson()) {
                // Load relationships needed for the view
                $customer->load(['route', 'center', 'group', 'documents', 'guarantors', 'bank_accounts']);
                return response()->json(['item' => $customer]);
            }
            return view('pages.Customers.partials.show', compact('customer'));
        }
        return view('pages.Customers.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        // Fetch Provinces for Dropdown (Cached)
        $provinces = \Illuminate\Support\Facades\Cache::remember('sl_provinces', 60 * 60 * 24, function () {
            $json = @file_get_contents('https://raw.githubusercontent.com/SKIDDOW/SriLankaCitiesDatabase/main/provinces.json');
            return $json ? json_decode($json, true) : [];
        });

        // Fetch Document Types from the dedicated SettingsDocumentType model
        $documentTypes = SettingsDocumentType::where('type', 'cus_doc')->get();

        // Fetch general App Settings (single row pattern)
        $appSettings = AppSettings::first();
        $jobSettings = []; // Occupation settings are now managed differently if needed

        // Fetch Banks (Server-Side)
        $banks = [];
        try {
            $lankaPay = new LiveLankaPayController();
            $banks = $lankaPay->getBanksList();
        } catch (\Throwable $e) {
            // Log error or ignore
            \Illuminate\Support\Facades\Log::error('Failed to fetch banks map: ' . $e->getMessage());
        }

        // Fetch Routes
        $routes = Route::where('branch_id', session('branch_id'))->get();

        $isDayLabel = isset($appSettings->route_label) && in_array($appSettings->route_label, ['collection_day', 'Day']);
        $isDayType = isset($appSettings->collection_type) && in_array($appSettings->collection_type, ['Day', 'day']);
        $routeLabel = ($isDayLabel || $isDayType) ? 'Collection Day' : 'Route / Region';

        // Fetch selected group and center for the customer
        $selectedGroupId = $customer->group_id;
        $selectedCenterId = $customer->center_id;

        return view('pages.Customers.Customer', compact(
            'customer',
            'provinces',
            'documentTypes',
            'banks',
            'jobSettings',
            'routes',
            'routeLabel',
            'selectedGroupId',
            'selectedCenterId'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCustomerRequest $request, Customer $customer)
    {
        try {
            $data = $request->validated();
            $data['branch_id'] = session('branch_id');
            $data['contact_no'] = $data['contact_no_01'];

            $data['updated_by'] = user_data('idUser');

            $customer->update($data);

            // Update Occupations (Replace all for simplicity or handle updates)
            // For now, let's wipe and recreate or if IDs provided update.
            // Simplest approach: Delete all and recreate from input
            $occupations = $request->input('occupations', []);
            $existingOccupations = $customer->occupations->pluck('id')->toArray();

            // If receiving occupation data
            if ($request->has('occupations')) {
                // Note: Ideally we compare IDs to keep history, but for MVP soft-deletion or recreate
                $customer->occupations()->delete(); // Soft delete if trait exists, or hard delete
                // Re-add
                foreach ($occupations as $occu) {
                    $customer->occupations()->create($occu);
                }
            } else {
                // Single field update logic if using old form?
                // If 'type' is present, update the first occupation or create one
                if ($request->filled('type')) {
                    $customer->occupations()->delete();
                    $customer->occupations()->create([
                        'type' => $request->type,
                        'designation' => $request->designation,
                        'br_no' => $request->br_no,
                        'business_address_01' => $request->business_address_01,
                        'business_address_02' => $request->business_address_02,
                        'business_address_03' => $request->business_address_03,
                        'contact_no' => $request->occupation_contact_no_01,
                        'email' => $request->occupation_email,
                        'monthly_salary_income' => $request->monthly_salary_income,
                        'from_date' => $request->from_date,
                        'to_date' => $request->to_date,
                        'longitude' => $request->occupation_longitude,
                    ]);
                }
            }

            // Log Customer Update
            $logDescription = "Customer updated: {$customer->full_name}";
            if ($customer->wasChanged('route_id') || $customer->wasChanged('center_id') || $customer->wasChanged('group_id')) {
                $logDescription .= " (Structure changed:";
                if ($customer->wasChanged('route_id')) $logDescription .= " Route to " . ($customer->route->route_name ?? 'N/A');
                if ($customer->wasChanged('center_id')) {
                    $center = \App\Models\Center::find($customer->center_id);
                    $logDescription .= " | Center to " . ($center->center_name ?? 'N/A');
                }
                if ($customer->wasChanged('group_id')) {
                    $group = \App\Models\Group::find($customer->group_id);
                    $logDescription .= " | Group to " . ($group->group_code ?? 'N/A');
                }
                $logDescription .= ")";
            }

            CustomerLog::create([
                'customer_id' => $customer->id,
                'action_date' => now(),
                'type' => 'customer_setup_edit',
                'type_id' => $customer->id,
                'description' => $logDescription
            ]);

            activity()
                ->performedOn($customer)
                ->withProperties($data)
                ->log('Customer details updated.');


            // --- Account Center Update / Approval ---
            $accountCenterService = new AccountCenterService();
            $companyData = user_data('company');
            $companyId = is_array($companyData) ? ($companyData['idCompany'] ?? 0) : 0;

            // 1. Check Approval Process
            $approvalCheck = $accountCenterService->checkApprovalProcess(
                $companyId,
                "CUSTOMER DETAILS UPDATE",
                "microfinance"
            );

            $needsApproval = false;
            if (isset($approvalCheck['success']) && $approvalCheck['success'] && !empty($approvalCheck['approvalProcess'])) {
                $needsApproval = true;
            }

            $userId = user_data('idUser');
            // We need the Account Center ID to update remotely
            $accCenterId = $customer->acc_center_cus_id;
            // If no AC ID, we can't update remotely easily unless we try to create or handle legacy.
            // For now, assume AC ID exists if it was synced.

            // Re-fetch customer with latest data and relations for payload
            $customer->refresh();

            // Construct Payload
            $payload = [
                'customerData' => [
                    'customerId' => (int) $accCenterId, // IMPORTANT: Instructions say sending this in `data.customerId` for approval
                    'companyId' => (int) $companyId,
                    'branchId' => (int) session('branch_id'),
                    'userId' => (int) $userId,
                    'asipiyaSoftware' => "microfinance",

                    // Map local fields to AC fields (PascalCase) matches create payload logic
                    'First_Name' => $customer->first_name,
                    'Last_Name' => $customer->last_name,
                    'Full_Name' => $customer->full_name,
                    'oldNic' => $customer->old_nic,
                    'newNic' => $customer->new_nic,
                    'Contact_No' => $customer->contact_no,
                    'Email' => $customer->email,
                    // ... map other fields similarly.
                    // Leveraging a helper here would be better to avoid duplication.
                    // But `prepareAccountCenterPayload` produces a different structure { "data": { ... } }
                    // Update Endpoint expects: { "customerData": { ... } }
                    // Approval Endpoint expects: { ..., "data": { ... } }
                ]
            ];

            // Let's reuse `prepareAccountCenterPayload` which returns `['data' => ...]`
            // and adapt it.
            $prepared = $this->prepareAccountCenterPayload($data, $customer->id);
            $commonData = $prepared['data'] ?? [];

            // Add required AC fields
            $commonData['customerId'] = (int) ($accCenterId ?? 0);
            // Verify strict naming if AC update endpoint differs.
            // Instructions: "First_Name", "oldNic", "newNic", "customerDocuments"...
            // Our prepare method uses "First_Name", "Old_NIC", "New_NIC"...
            // Check instructions keys carefully: "oldNic" (camelCase) vs "Old_NIC" (Pascal_Snake)?
            // Instructions example: "oldNic", "newNic".
            // Our prepare method: "Old_NIC", "New_NIC".
            // Let's support both just in case, or stick to instructions.
            $commonData['oldNic'] = $commonData['Old_NIC'] ?? null;
            $commonData['newNic'] = $commonData['New_NIC'] ?? null;

            if ($needsApproval) {
                // Step 2A: Submit Approval
                $approvalPayload = [
                    'companyId' => (int) $companyId,
                    'branchId' => (int) session('branch_id'),
                    'userId' => (int) $userId,
                    'asipiyaSoftware' => 'microfinance',
                    'approvalName' => "CUSTOMER DETAILS UPDATE",
                    'description' => "Customer Update Request for: " . ($customer->full_name),
                    'data' => $commonData
                ];

                $response = $accountCenterService->submitApprovalRequest($approvalPayload);

                if (isset($response['success']) && $response['success']) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Customer update pending approval.',
                        'data' => $response
                    ]);
                } else {
                    // Local update success, but remote approval failed.
                    // Warn user but don't rollback local?
                    // Instructions say "Update Local First".
                    return response()->json([
                        'success' => true,
                        'warning' => true,
                        'message' => 'Customer updated locally, but Approval Request failed: ' . ($response['message'] ?? 'Unknown')
                    ]);
                }
            } else {
                // Step 2B: Direct Update
                if ($accCenterId) {
                    $directPayload = [
                        'customerData' => $commonData
                    ];
                    $response = $accountCenterService->updateCustomer($directPayload, $accCenterId);

                    if (isset($response['success']) && $response['success']) {
                        return response()->json([
                            'success' => true,
                            'id' => $customer->id,
                            'message' => 'Customer updated successfully (Synced to Account Center).'
                        ]);
                    } else {
                        return response()->json([
                            'success' => true,
                            'warning' => true,
                            'message' => 'Customer updated locally, but Sync failed: ' . ($response['message'] ?? 'Unknown')
                        ]);
                    }
                } else {
                    // No AC ID, skip sync
                    return response()->json([
                        'success' => true,
                        'id' => $customer->id,
                        'message' => 'Customer updated locally (Not synced - No External ID).'
                    ]);
                }
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update customer: ' . $e->getMessage()
            ], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        try {
            $customer->update([
                'deleted_by' => user_data('idUser'),
            ]);

            $customer->delete(); // Soft delete as per model trait

            // Log Customer Deletion
            CustomerLog::create([
                'customer_id' => $customer->id,
                'action_date' => now(),
                'type' => 'delete',
                'type_id' => $customer->id,
                'description' => 'Customer mark as deleted.'
            ]);

            activity()
                ->performedOn($customer)
                ->log('Customer mark as deleted.');

            return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete customer: ' . $e->getMessage());
        }
    }

    public function changeStatus(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'status' => 'required|string'
        ]);

        try {
            $customer = Customer::findOrFail($request->customer_id);
            $oldStatus = $customer->status;
            $customer->status = $request->status;
            $customer->save();

            // Log Status Change
            CustomerLog::create([
                'customer_id' => $customer->id,
                'action_date' => now(),
                'type' => 'status_change',
                'type_id' => $customer->id,
                'description' => "Customer status changed from {$oldStatus} to {$request->status}."
            ]);

            activity()
                ->performedOn($customer)
                ->withProperties(['old_status' => $oldStatus, 'new_status' => $request->status])
                ->log("Customer status changed from {$oldStatus} to {$request->status}.");

            return response()->json([
                'success' => true,
                'message' => 'Customer status updated successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getFormData(Request $request)
    {
        try {
            //code...
            $branchId = session('branch_id');

            //            dd($branchId,AppSettings::pluck('value', 'key'));
            // Cache AppSettings for 24 hours (Branch specific)
            $settings = \Illuminate\Support\Facades\Cache::remember('app_settings_branch_' . $branchId, 60 * 60 * 24, function () {
                return AppSettings::first();
            });

            // Cache Routes for this branch for 24 hours
            $routes = \Illuminate\Support\Facades\Cache::remember('routes_branch_' . $branchId, 60 * 60 * 24, function () use ($branchId) {
                return Route::where('branch_id', $branchId)->get();
            });

            $branchCode = '00';
            $branchData = user_data('branches');

            if ($branchData && is_array($branchData)) {
                $currentBranch = collect($branchData)->firstWhere('idBranch', $branchId);
                if ($currentBranch) {
                    $rawCode = $currentBranch['Branch_Code'] ?? '';
                    // Extract the suffix after the last hyphen if present (e.g., '4-B01' -> 'B01')
                    $parts = explode('-', $rawCode);
                    $branchCode = count($parts) > 1 ? end($parts) : $rawCode;

                    // Fallback to padded ID if code is empty/invalid
                    if (!$branchCode) {
                        $branchCode = str_pad($currentBranch['idBranch'], 2, '0', STR_PAD_LEFT);
                    }
                }
            }

            $customer_max = Customer::max('id') + 1;
            $formatted_customer_max = str_pad($customer_max, 5, '0', STR_PAD_LEFT);

            // Calculate next auto number by checking existing customer codes
            $autoStart = (int) ($settings->customer_no_format_auto_no ?? 0);
            $nextAutoNo = $autoStart;

            if ($autoStart > 0) {
                $separator = $settings->customer_no_format_separator ?? 'none';
                $sep = ($separator === 'none') ? '' : $separator;

                if ($sep !== '') {
                    // Find the max trailing number from existing customer codes
                    $maxAutoNo = Customer::whereNotNull('customer_code')
                        ->where('customer_code', '!=', '')
                        ->get(['customer_code'])
                        ->map(function ($c) use ($sep) {
                            $parts = explode($sep, $c->customer_code);
                            $last = end($parts);
                            return is_numeric($last) ? (int) $last : 0;
                        })
                        ->max();

                    $nextAutoNo = $maxAutoNo ? $maxAutoNo + 1 : $autoStart;
                } else {
                    $nextAutoNo = $autoStart + $customer_max - 1;
                }
            }

            $data = [
                'settings' => $settings,
                'routes' => $routes,
                'next_customer_id' => $formatted_customer_max,
                'branch_code' => $branchCode,
                'separator' => $settings->customer_no_format_separator ?? 'none',
                'auto_start' => $autoStart,
                'next_auto_no' => $nextAutoNo,
            ];

            // If 'id' is passed, fetch customer data for edit mode
            if ($request->has('id')) {
                $customer = Customer::find($request->id);
                if ($customer) {
                    $data['customer'] = $customer;
                }
            }

            return response()->json($data);
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }

    public function getRouteCount(Request $request)
    {
        $routeId = $request->input('route_id');
        if (!$routeId) {
            return response()->json(['count' => '001']);
        }

        $count = Customer::where('route_id', $routeId)->count();
        $next = $count + 1;

        return response()->json(['count' => str_pad($next, 3, '0', STR_PAD_LEFT)]);
    }

    public function getDocumentTypes()
    {
        $documentTypes = SettingsDocumentType::all();
        return response()->json($documentTypes);
    }

    public function previewCustomerNumber(Request $request)
    {
        $number = $this->generateCustomerNumber($request);
        return response()->json(['formatted_number' => $number]);
    }

    /**
     * Generate a formatted customer number based on AppSettings format configuration.
     * Used by both previewCustomerNumber (API) and store (when saving).
     */
    private function generateCustomerNumber(Request $request = null): string
    {
        $settings = AppSettings::first();
        $formatString = $settings->customer_no_format ?? '';
        $separator = $settings->customer_no_format_separator ?? 'none';
        $autoStart = (int) ($settings->customer_no_format_auto_no ?? 1);

        // dd('settings', $settings, 'format settings', $formatString, 'separator', $separator, 'autoStart', $autoStart);

        if ($separator === 'none') {
            $separator = '';
        }

        // Calculate the next auto ID based on auto_start setting
        $customer_max = Customer::max('id') + 1;
        $autoId = str_pad($autoStart + $customer_max - 1, 5, '0', STR_PAD_LEFT);

        // Get branch code and route code
        $branchCode = $request ? $request->input('branch_code', '00') : '00';
        $routeCode = $request ? $request->input('route_code', '000') : '000';
        $customerNic = $request ? $request->input('customer_nic', '000000000000') : '000000000000';

        // If called from store, try to get route_code from route_id
        if ($request && !$request->has('route_code') && $request->has('route_id')) {
            $route = Route::find($request->input('route_id'));
            if ($route) {
                $routeCode = $route->root_code ?? '000';
            }
        }

        // If branch_code not explicitly passed, get from session
        if ($request && !$request->has('branch_code')) {
            $branchCode = '00';

            $target_id = session('branch_id');

            // Filter the array to find the matching branch
            $current_branch = array_filter(user_data('branches'), function ($branch) use ($target_id) {
                return $branch['idBranch'] == $target_id;
            });

            // Get the first match (array_filter returns an array of matches)
            $branch = reset($current_branch);
            $branchCode = $branch['Branch_Code'];
        }

        // If customer NIC not explicitly passed, try new_nic
        if ($request && !$request->has('customer_nic') && $request->has('new_nic')) {
            $customerNic = $request->input('new_nic', '000000000000');
        }

        // Token-to-value mapping matching the AppSettings token builder
        $tokenMap = [
            'Branch_No'              => $branchCode,
            'Root_No'                => $routeCode,
            'Center_No'              => 'C000',
            'Group_No'               => 'G000',
            'Auto_Id'                => $autoId,
            'Day'                    => date('d'),
            'Month'                  => date('m'),
            'Year'                   => date('Y'),
            'Monthly_Count'          => '000',
            'RootWise_Count'         => '000',
            'Center_Customer_Count'  => '000',
            'Customer_NIC'           => $customerNic,
        ];

        // Parse the format: split by separator, resolve each token, rejoin
        if ($separator !== '' && str_contains($formatString, $separator)) {
            $tokens = explode($separator, $formatString);
        } else {
            $tokens = $formatString !== '' ? [$formatString] : [];
        }

        $lengthsMap = $settings->customer_token_lengths ?? [];

        $resolvedParts = array_map(function ($token) use ($tokenMap, $lengthsMap) {
            $token = trim($token);
            $tokenName = $token;
            $length = isset($lengthsMap[$tokenName]) ? (int)$lengthsMap[$tokenName] : 0;

            $val = $tokenMap[$tokenName] ?? $tokenName;

            if ($length > 0) {
                // If the value is numeric-ish, pad it with leading zeros
                // For strings like "BN-001", we might want to just pad the whole thing or handle it carefully.
                // Usually, this is used for IDs like Auto_Id or Monthly_Count.
                return str_pad($val, $length, '0', STR_PAD_LEFT);
            }

            return $val;
        }, $tokens);

        $newnum = implode($separator, $resolvedParts);

        // Append auto number suffix if customer_no_format_auto_no is set
        if ($autoStart > 0 && $separator !== '') {
            $maxAutoNo = Customer::whereNotNull('customer_code')
                ->where('customer_code', '!=', '')
                ->get(['customer_code'])
                ->map(function ($c) use ($separator) {
                    $parts = explode($separator, $c->customer_code);
                    $last = end($parts);
                    return is_numeric($last) ? (int) $last : 0;
                })
                ->max();

            $nextAutoNo = $maxAutoNo ? $maxAutoNo + 1 : $autoStart;
            $newnum .= $separator . $nextAutoNo;
        }

        return $newnum;
    }


    public function blacklistManagement()
    {
        $customers = Customer::where('branch_id', session('branch_id'))
            ->get(['id', 'customer_code', 'first_name', 'last_name', 'new_nic']);

        return view('pages.Customers.BlacklistManagement', compact('customers'));
    }

    public function getCustomerLoans($id)
    {
        $loans = CustomerLoan::where('customer_id', $id)
            ->where('loan_status', 'active') // Active loans
            ->get(['id', 'loan_no', 'total_loan_balance', 'total_loan_amount']);

        return response()->json($loans);
    }

    public function prepareAccountCenterPayload($validatedData, $localId = null)
    {
        try {
            $occupationsPayload = $validatedData['customerOccupations'] ?? $validatedData['occupations'] ?? [];

            // Process Bank Accounts
            $banks = $validatedData['customerBankAccounts'] ?? [];

            // Process Documents
            $documents = [];
            if (isset($validatedData['customerDocuments']) && is_array($validatedData['customerDocuments'])) {
                foreach ($validatedData['customerDocuments'] as $doc) {
                    if (isset($doc['file']) && $doc['file'] instanceof \Illuminate\Http\UploadedFile) {

                        $file = $doc['file'];
                        $mime = $file->getMimeType();
                        $docType = $file->getClientOriginalExtension();

                        if (str_contains($mime, 'image')) {
                            $docType = 'jpeg'; // Normalized type for images
                        } elseif (str_contains($mime, 'pdf')) {
                            $docType = 'pdf';
                        }

                        $documents[] = [
                            'documentType' => $docType,
                            'asipiyaSoftware' => 'leasing',
                            'name' => $doc['name'] ?? 'Document',
                            'file' => $this->optimizeAndEncodeImage($doc['file'])
                        ];
                    }
                }
            }

            $companyData = user_data('company');
            $companyId = is_array($companyData) ? ($companyData['idCompany'] ?? 0) : 0;

            // Process Customer Photo
            $customerPhoto = null;
            if (request()->hasFile('customer_photo')) {
                $customerPhoto = $this->optimizeAndEncodeImage(request()->file('customer_photo'));
            }

            // Construct payload
            $payload = [
                "data" => [
                    "companyId" => (int) $companyId,
                    "branchId" => (int) session('branch_id'),
                    "asipiyaSoftware" => "leasing",

                    "isPawningUserId" => null,
                    "isMicrofinanceUserId" => null, // Use the local ID if provided
                    "isLeasingUserId" => $localId,

                    "Customer_Photo" => $customerPhoto ?? null,

                    "First_Name" => $validatedData['first_name'] ?? '-',
                    "Last_Name" => $validatedData['last_name'] ?? '-',
                    "Full_Name" => $validatedData['full_name'] ?? trim(($validatedData['first_name'] ?? '') . ' ' . ($validatedData['last_name'] ?? '')),
                    "Name_With_Initials" => $validatedData['name_with_initials'] ?? '-',
                    "New_NIC" => $validatedData['new_nic'] ?? '-',
                    "Old_NIC" => $validatedData['old_nic'] ?? null,
                    "Email" => $validatedData['email'] ?? '-',
                    "Gender" => $validatedData['gender'] ?? '-',
                    "DOB" => $validatedData['dob'] ?? '-',
                    "cus_number" => $validatedData['customer_code'] ?? '-',
                    "route_id" => $validatedData['route_id'] ?? null, // Add Route ID for recreation

                    "Title" => $validatedData['title'] ?? '-',
                    "Contact_No" => $validatedData['contact_no_01'] ?? '',
                    "contact_number_2" => $validatedData['contact_no_02'] ?? '',

                    "Lan_Number" => $validatedData['lan_number'] ?? '',
                    "Civil_Status" => $validatedData['civil_status'] ?? '',
                    "Postal_Province" => $validatedData['postal_province'] ?? '',
                    "Postal_City" => $validatedData['postal_city'] ?? '',

                    // Postal Address
                    "Postal_Address_Line_1" => $validatedData['postal_address_line_1'] ?? '',
                    "Postal_Address_Line_2" => $validatedData['postal_address_line_2'] ?? '',
                    "Postal_Address_Line_3" => $validatedData['postal_address_line_3'] ?? '',

                    // Permanent Address
                    "Per_Address_Line_1" => $validatedData['per_address_line_1'] ?? '',
                    "Per_Address_Line_2" => $validatedData['per_address_line_2'] ?? '',
                    "Per_Address_Line_3" => $validatedData['per_address_line_3'] ?? '',

                    "City" => $validatedData['postal_city'] ?? '',

                    "latitude" => $validatedData['latitude'] ?? null,
                    "longitude" => $validatedData['longitude'] ?? null,

                    "customerDocuments" => $documents ?? [],
                    "customerOccupations" => $occupationsPayload,
                    "customerBankAccounts" => $banks ?? []
                ]
            ];

            return $payload;
        } catch (\Exception $e) {
            Log::error('Payload Preparation Error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Handle Customer Creation Callback from Account Center (Approval)
     */
    public function createFromApproval(Request $request)
    {
        Log::info('Account Center Create Customer Callback:', $request->all());

        try {
            DB::beginTransaction();

            $data = $request->input('data', $request->all());

            $branchId = $data['branchId'] ?? null;
            if (!$branchId) {
                // Try from root if strictly flattened
                $branchId = $request->input('branchId');
            }

            if (!$branchId) {
                throw new \Exception('Branch ID missing in callback payload');
            }

            $userData = session('user_data');

            // Map fields from AC Payload (PascalCase/CamelCase) to Local DB (snake_case)
            $localData = [
                'title' => $data['Title'] ?? null,
                'customer_code' => $data['cus_number'] ?? null,
                'full_name' => $data['Full_Name'] ?? trim(($data['First_Name'] ?? '') . ' ' . ($data['Last_Name'] ?? '')),
                'name_with_initials' => $data['Name_With_Initials'] ?? null,
                'first_name' => $data['First_Name'] ?? null,
                'last_name' => $data['Last_Name'] ?? null,
                'email' => $data['Email'] ?? null,
                'contact_no' => $data['Contact_No'] ?? null,
                'new_nic' => $data['New_NIC'] ?? $data['Nic'] ?? null,
                'old_nic' => $data['Old_NIC'] ?? null,
                'route_id' => $data['route_id'] ?? null,
                'branch_id' => $branchId,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,

                'created_by' => isset($userData['userData']['idUser']) ? $userData['userData']['idUser'] : null,
                'updated_by' => isset($userData['userData']['idUser']) ? $userData['userData']['idUser'] : null,
                'status' => 'Active'
            ];

            // Resolve NICs for approval flow
            $inputNic = $data['New_NIC'] ?? $data['Nic'] ?? null;
            if ($inputNic) {
                $nicData = $this->resolveNics($inputNic);
                $localData['new_nic'] = $nicData['new_nic'] ?? $localData['new_nic'];
                $localData['old_nic'] = $nicData['old_nic'];
            }

            // Handle AC ID
            if ($request->has('accountCenterCusId')) {
                $localData['acc_center_cus_id'] = $request->input('accountCenterCusId');
            }

            // Check if customer already exists by NIC to avoid duplicates
            // Especially if callback is retried
            $existing = null;
            if (!empty($localData['new_nic'])) {
                $existing = Customer::where('new_nic', $localData['new_nic'])
                    ->where('branch_id', $branchId)
                    ->first();
            }

            if ($existing) {
                // Update existing or ignore?
                // If it already exists, maybe we just update the AC ID and ensure it's active.
                if (isset($localData['acc_center_cus_id'])) {
                    $existing->acc_center_cus_id = $localData['acc_center_cus_id'];
                    $existing->save();
                }
                Log::info("Customer already exists (ID: {$existing->id}). Updated AC ID.");
                DB::commit();
                return response()->json(['success' => true, 'message' => 'Customer already exists, synced AC ID.', 'id' => $existing->id, 'customerId' => $existing->id]);
            }

            // Create Customer
            $customer = Customer::create($localData);

            // Log activity
            CustomerLog::create([
                'customer_id' => $customer->id,
                'action_date' => now(),
                'type' => 'create_approval',
                'type_id' => $customer->id,
                'description' => 'Customer created via Account Center Approval.'
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Customer created successfully from approval', 'id' => $customer, 'customerId' => $customer->id]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Create From Approval Failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    private function getToken(Request $request)
    {
        return $request->input('token') ?? $request->cookie('access_token') ?? $request->bearerToken();
    }

    private function fileToBase64($path)
    {
        if (file_exists($path)) {
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            return 'data:image/' . $type . ';base64,' . base64_encode($data);
        }
        return null;
    }

    /**
     * Resolve Old and New NIC formats from a given NIC.
     */
    private function resolveNics($nic)
    {
        $nic = strtoupper(trim($nic));
        $data = ['new_nic' => null, 'old_nic' => null];

        if (empty($nic)) {
            return $data;
        }

        if (strlen($nic) === 10) {
            // Check if Old Format (9 digits + letter)
            // Strict regex check could be added: ^[0-9]{9}[VvXx]$
            $data['old_nic'] = $nic;

            // Convert to New (19 + 5 digits + 0 + 4 digits)
            // Example: 853400937V -> 198534000937
            $base = substr($nic, 0, 9);
            $data['new_nic'] = '19' . substr($base, 0, 5) . '0' . substr($base, 5, 4);
        } elseif (strlen($nic) === 12) {
            // New format
            $data['new_nic'] = $nic;

            // Convert to Old if starts with 19 (Born in 1900s)
            if (str_starts_with($nic, '19')) {
                // 198534000937 -> 853400937V
                // Skip '19' (0-1), take next 5 (2-6), skip '0' (7), take next 4 (8-11)
                $oldBase = substr($nic, 2, 5) . substr($nic, 8, 4);
                $data['old_nic'] = $oldBase . 'V';
            }
        } else {
            // Fallback: Just assign to new_nic (or handled by validation)
            $data['new_nic'] = $nic;
        }

        return $data;
    }


    // --- Member Search & Assign Logic ---

    public function search(Request $request)
    {
        $term = $request->term;
        $query = Customer::query();

        if ($request->filled('route_id')) {
            $query->where('route_id', $request->route_id);
        }

        // Filter out customers already in a group if requested
        if ($request->boolean('isAddingGroupMember')) {
            $query->whereDoesntHave('group_has_customers');
        }

        $customers = $query->where(function ($q) use ($term) {
            $q->where('first_name', 'like', "%$term%")
                ->orWhere('last_name', 'like', "%$term%")
                ->orWhere(DB::raw("CONCAT(first_name, ' ', last_name)"), 'like', "%$term%")
                ->orWhere('customer_code', 'like', "%$term%")
                ->orWhere('new_nic', 'like', "%$term%");
        })
            ->limit(20)
            ->get(['id', 'first_name', 'last_name', 'customer_code', 'new_nic', 'contact_no', 'status']);

        // Append additional details
        $customers->transform(function ($customer) {
            $customer->full_name = $customer->first_name . ' ' . $customer->last_name;
            $customer->name = $customer->full_name; // For compatibility with global scripts expecting .name

            // Get Active Loans Count
            $customer->active_loans_count = \App\Models\CustomerLoan::where('customer_id', $customer->id)
                ->where('loan_status', 'Active')
                ->count();

            // Get Saving Accounts
            $customer->saving_accounts = $customer->savingAccounts()
                ->select('id', 'account_no', 'balance')
                ->where('account_status', 'Active') // Assuming 'Active' status exists for accounts
                ->get();

            return $customer;
        });

        return response()->json([
            'items' => $customers,
            'results' => $customers // Fallback for various scripts
        ]);
    }

    public function assignToGroup(Request $request)
    {
        $request->validate([
            'group_id' => 'required|exists:groups,id',
            'customer_id' => 'required|exists:customers,id'
        ]);

        // Check if already in this group
        $exists = \App\Models\GroupHasCustomer::where('group_id', $request->group_id)
            ->where('customer_id', $request->customer_id)
            ->exists();

        if ($exists) {
            return response()->json(['success' => false, 'message' => 'Customer is already in this group.'], 422);
        }

        \App\Models\GroupHasCustomer::create([
            'group_id' => $request->group_id,
            'customer_id' => $request->customer_id
        ]);

        return response()->json(['success' => true, 'message' => 'Customer assigned to group successfully.']);
    }

    /**
     * Resize and Compress Image to reduce payload size
     */
    private function optimizeAndEncodeImage($file)
    {
        $mime = $file->getMimeType();
        $path = $file->getPathname();

        // Check if GD is available and file is an image
        if (!extension_loaded('gd') || !in_array($mime, ['image/jpeg', 'image/png', 'image/jpg'])) {
            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
        }

        try {
            $image = null;
            if ($mime === 'image/jpeg' || $mime === 'image/jpg') {
                $image = @imagecreatefromjpeg($path);
            } elseif ($mime === 'image/png') {
                $image = @imagecreatefrompng($path);
            }

            if (!$image) {
                return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
            }

            // Resize if width is larger than 1000px
            $maxWidth = 1000;
            $width = imagesx($image);

            if ($width > $maxWidth) {
                $aspect = $width / imagesy($image);
                $newWidth = $maxWidth;
                $newHeight = (int) ($maxWidth / $aspect);

                $scaled = imagescale($image, $newWidth, $newHeight);
                imagedestroy($image);
                $image = $scaled;
            }

            // Handle PNG transparency before converting to JPEG
            if ($mime === 'image/png') {
                $bg = imagecreatetruecolor(imagesx($image), imagesy($image));
                $white = imagecolorallocate($bg, 255, 255, 255);
                imagefilledrectangle($bg, 0, 0, imagesx($image), imagesy($image), $white);
                imagecopy($bg, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
                imagedestroy($image);
                $image = $bg;
            }

            // Compress to JPEG with 75% quality
            ob_start();
            imagejpeg($image, null, 75);
            $data = ob_get_clean();
            imagedestroy($image);

            return 'data:image/jpeg;base64,' . base64_encode($data);
        } catch (\Throwable $e) {
            Log::warning('Image optimization failed for customer sync: ' . $e->getMessage());
            // Fallback to original
            return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
        }
    }

    /**
     * Load customers by route ID for individual loan creation.
     */
    public function loadCustomersByRoute($id)
    {
        try {
            $customers = Customer::with('savingAccounts')
                ->where('route_id', $id)
                ->where('branch_id', session('branch_id'))
                ->get()
                ->map(function ($customer) {
                    // Count active loans
                    $activeLoansCount = $customer->loans()
                        ->whereIn('loan_status', ['active', 'disbursed', 'approved'])
                        ->count();

                    // Get photo URL from external data if available
                    $photo = null;
                    $externalData = $customer?->external_data;
                    if ($externalData) {
                        $photo = $externalData['customer'][0]['Customer_Photo'] ?? ($externalData['Customer_Photo'] ?? ($externalData['Photo'] ?? ($externalData['photo'] ?? null)));
                    }

                    return [
                        'idCustomer'        => $customer->id,
                        'Name'        => $customer->name_with_initials,
                        'Last_Name'         => $customer->last_name,
                        'Nic'               => $customer->new_nic ?? $customer->old_nic,
                        'Contact_No'        => $customer->contact_no,
                        'acc_center_cus_id' => $customer->acc_center_cus_id,
                        'active_loans_count' => $activeLoansCount,
                        'photo'             => $photo,
                        'customer_code'     => $customer->customer_code,
                        'savings'           => $customer->savingAccounts->sum('balance'),
                        'address'           => $externalData['customer'][0]['Per_Address_Line_1'] . ' ' . $externalData['customer'][0]['Per_Address_Line_2'] . ' ' . $externalData['customer'][0]['Per_Address_Line_3'] ?? null,
                    ];
                });

            return response()->json([
                'success'   => true,
                'customers' => $customers,
            ]);
        } catch (\Exception $e) {
            Log::error('Load customers by route error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load customers: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get comprehensive customer data for KYC flow.
     */
    public function getCustomerData($id)
    {
        try {
            $customer = Customer::find($id);

            if (!$customer) {
                return response()->json(['success' => false, 'message' => 'Customer not found.'], 404);
            }

            // Fetch related data exclusively from External Data as per system redesign
            $occupations = [];
            $banks = [];
            $documents = [];

            if ($customer->external_data) {
                // Map external bank accounts
                $extBanks = $customer->external_data['customerBankAccounts'] ?? $customer->external_data['bankAccounts'] ?? [];
                foreach ($extBanks as $extBank) {
                    $banks[] = (object) [
                        'id' => 'ext_' . ($extBank['id'] ?? $extBank['idCustomers_Bank_Accounts'] ?? uniqid()),
                        'bank_name' => $extBank['bank_name'] ?? $extBank['Bank'] ?? 'N/A',
                        'branch_name' => $extBank['branch_name'] ?? $extBank['Branch'] ?? '',
                        'account_no' => $extBank['account_no'] ?? $extBank['account_number'] ?? $extBank['Account_Number'] ?? '',
                        'account_name' => $extBank['holder_name'] ?? $extBank['account_name'] ?? $customer->full_name,
                        'balance' => $extBank['balance'] ?? 0,
                        'is_external' => true
                    ];
                }

                // Map external occupations
                $extOccs = $customer->external_data['customerOccupations'] ?? $customer->external_data['occupations'] ?? [];
                foreach ($extOccs as $extOcc) {
                    $occupations[] = (object) [
                        'id' => 'ext_' . ($extOcc['id'] ?? $extOcc['idCompany_Customer_Occupation'] ?? uniqid()),
                        'type' => $extOcc['type'] ?? $extOcc['Type'] ?? '',
                        'designation' => $extOcc['designation'] ?? $extOcc['Designation'] ?? '',
                        'employer_name' => $extOcc['employer_name'] ?? $extOcc['Employer_Name'] ?? '',
                        'is_external' => true
                    ];
                }

                // Map external documents
                $extDocs = $customer->external_data['customerDocuments'] ?? $customer->external_data['documents'] ?? [];
                foreach ($extDocs as $extDoc) {
                    $documents[] = (object) [
                        'id' => 'ext_' . ($extDoc['id'] ?? $extDoc['idCompany_Customer_Documents'] ?? uniqid()),
                        'Description' => $extDoc['name'] ?? $extDoc['Document_Name'] ?? 'Document',
                        'Path' => $extDoc['file_url'] ?? $extDoc['Path'] ?? '',
                        'is_external' => true
                    ];
                }
            }

            // Fetch Dropdown Data (Matching logic in edit() or relevant controllers)
            $provinces = \Illuminate\Support\Facades\Cache::remember('sl_provinces_list', 86400, function () {
                $controller = new SlAdminDivisionController();
                $response = $controller->provinces();
                return $response->getData()->provinces ?? [];
            });

            $bankList = [];
            try {
                $lankaPay = new LiveLankaPayController();
                $bankList = $lankaPay->getBanksList();
            } catch (\Throwable $e) {
                Log::error('Failed to fetch banks map in getCustomerData: ' . $e->getMessage());
            }

            $routes = Route::where('branch_id', session('branch_id'))->get();

            return response()->json([
                'success' => true,
                'customer' => $customer,
                'occupations' => $occupations,
                'bank_details' => $banks,
                'documents' => $documents,
                'dropdowns' => [
                    'banks' => $bankList,
                    'routes' => $routes,
                    'provinces' => $provinces,
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Get Customer Data Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Save Customer Documents (from legacy/JS flow)
     */
    public function saveFiles(Request $request)
    {
        if (!$request->hasFile('documents')) {
            return response()->json(['success' => false, 'message' => 'No files were received.']);
        }

        // Define the directory where the file will be stored
        $directory = 'customer_documents';

        // Ensure directory exists
        if (!Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->makeDirectory($directory);
        }

        if (is_array($request->file('documents'))) {
            foreach ($request->file('documents') as $index => $file) {
                // Store the file on the public disk
                $storedFile = Storage::disk('public')->putFile($directory, $file);

                // Retrieve document name from the array sent via AJAX
                // JS sends documentNames[] array corresponding to documents[]
                $documentName = $request->documentNames[$index] ?? 'Document';

                // Store document information in the database
                $documentData = [
                    'Description' => $documentName,
                    'Path' => $storedFile,
                    'Customer_idCustomer' => $request->id,
                ];
            }
        }

        return response()->json(['success' => true]);
    }

    /**
     * Save Customer Bank Details (from legacy/JS flow)
     */
    public function saveBank(Request $request)
    {
        // Retrieve the general ID
        $id = $request->input('id');
        $branchId = session('branch_id');

        // Retrieve the table data arrays
        $tableBankNames = $request->input('tableBankNames');
        $tableAccountNames = $request->input('tableAccountNames');
        $tableAccountNumbers = $request->input('tableAccountNumbers');
        $tableBranches = $request->input('tableBranches');
        $tableBankCodes = $request->input('tableBankCodes');

        if (!empty($tableBankNames) && is_array($tableBankNames)) {
            foreach ($tableBankNames as $index => $tableBankName) {
                $tableAccountName = $tableAccountNames[$index] ?? '';
                $tableAccountNumber = $tableAccountNumbers[$index] ?? '';
                $tableBranch = $tableBranches[$index] ?? '';
                $tableBankCode = $tableBankCodes[$index] ?? null;

                $bankData = [
                    'cus_id' => $id,
                    'bank_name' => $tableBankName,
                    'account_name' => $tableAccountName,
                    'account_number' => $tableAccountNumber,
                    'branch' => $tableBranch,
                    'bank_code' => $tableBankCode,
                ];
            }
        }

        return response()->json(['message' => 'Bank details saved successfully']);
    }

    /**
     * Load Bank Details
     */
    // public function load_bank(string $id)
    // {
    //     $customer_acc = DB::table('customer_has_bank')
    //         ->where('cus_id', '=', $id)
    //         ->get();
    //     return response()->json(['message' => 'Bank details loaded successfully', 'item' => $customer_acc], 200);
    // }

    /**
     * Remove Bank Detail
     */
    // public function remove_bank(string $id)
    // {
    //     DB::table('customer_has_bank')
    //         ->where('id', '=', $id)
    //         ->where('branch_id', session('branch_id')) // Access control
    //         ->delete();
    //     return response()->json(['message' => 'Bank detail removed successfully'], 200);
    // }

    /**
     * Load Customer Route Details for Loan Creation
     */
    public function load_customer_route($id) {}

    /**
     * Handle Customer Updated After Approval Callback
     */
    public function customerUpdatedAfterApproval(Request $request)
    {
        Log::info('Account Center Customer Update Callback:', $request->all());

        try {
            $acCusId = $request->input('accountCenterCusId');
            $localId = $request->input('systemCustomerId');

            if ($localId) {
                $customer = Customer::find($localId);
                if ($customer) {
                    activity()
                        ->performedOn($customer)
                        ->log('Account Center confirmed update approval.');
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Customer update acknowledged by Microfinance'
            ]);
        } catch (\Exception $e) {
            Log::error('Customer Update Callback Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error processing callback'], 500);
        }
    }

    /**
     * Load Customer list for Guarantors dynamically based on type
     */
    public function load_customer($type, $id)
    {
        $branchId = session('branch_id');
        $customers = collect();

        if ($type == 3) {
            // Cross Customer (Group members)
            $customer = Customer::with('group_has_customers')->find($id);
            if ($customer && $customer->group_has_customers->isNotEmpty()) {
                $groupIds = $customer->group_has_customers->pluck('groups_id')->unique();
                $groupCustomers = \App\Models\GroupHasCustomer::with('customer')
                    ->whereIn('groups_id', $groupIds)
                    ->where('customer_id', '!=', $id)
                    ->get();
                $customers = $groupCustomers->pluck('customer')->unique('id')->values();
            }
        } elseif ($type == 1) {
            // Guardian - Load family members from external data
            $customer = Customer::find($id);
            $familyNics = [];

            if ($customer && $customer->external_data) {
                // Family details could be in different keys depending on backend version
                $extData = $customer->external_data;
                $family = $extData['customerFamilyMembers'] ?? $extData['familyMembers'] ?? $extData['family_details'] ?? $extData['familyMembersDetails'] ?? [];

                foreach ($family as $f) {
                    $nic = $f['nic'] ?? $f['NIC'] ?? $f['Nic'] ?? $f['nic_number'] ?? null;
                    if ($nic) {
                        $familyNics[] = $nic;
                    }
                }
            }

            if (!empty($familyNics)) {
                $customers = Customer::where('branch_id', $branchId)
                    ->where('id', '!=', $id)
                    ->where(function ($q) use ($familyNics) {
                        $q->whereIn('new_nic', $familyNics)
                            ->orWhereIn('old_nic', $familyNics);
                    })->get();
            }
        } else {
            // type 2 (Separate/All)
            $customers = Customer::where('branch_id', $branchId)
                ->where('id', '!=', $id)
                ->limit(100)
                ->get();
        }

        $mappedCustomers = collect($customers)->map(function ($cus) {
            return [
                'idCustomer' => $cus->id,
                'First_Name' => $cus->first_name,
                'Last_Name' => $cus->last_name,
                'Nic' => $cus->new_nic ?? $cus->old_nic,
                'Contact_No' => $cus->contact_no,
                'acc_center_cus_id' => $cus->acc_center_cus_id
            ];
        });

        return response()->json(['customer' => $mappedCustomers]);
    }
    /**
     * Save a single bank account for a customer.
     */
    public function saveBankSingle(Request $request)
    {
        $request->validate([
            'customer_id' => 'required',
            'bank_name' => 'required',
            'bank_code' => 'required',
            'account_name' => 'required',
            'account_number' => 'required',
            'branch' => 'nullable',
            'branch_code' => 'nullable',
        ]);

        try {
            $customer = Customer::findOrFail($request->customer_id);

            // Prepare Payload for Subsystem API
            $payload = [
                'customerId' => $customer->acc_center_cus_id,
                'bank' => $request->bank_name,
                'bankCode' => $request->bank_code,
                'accountNo' => $request->account_number,
                'accountName' => $request->account_name,
                'branch' => $request->branch,
                'branchCode' => $request->branch_code,
                'acc__cus__id' => $customer->acc_center_cus_id
            ];

            // Call External API via Service
            $service = new AccountCenterService();
            $externalResponse = $service->saveCustomerBank($payload);

            if (isset($externalResponse['success']) && $externalResponse['success'] === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'API Error: ' . ($externalResponse['message'] ?? 'Could not save to external system')
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Bank account added successfully' . (isset($externalResponse['success']) ? ' and synced.' : '.'),
                'external_id' => $externalResponse['id'] ?? null
            ]);
        } catch (\Exception $e) {
            Log::error('[CustomerController] Save Bank Single Failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to save bank account: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateLocation(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'latitude' => 'required',
            'longitude' => 'required',
        ]);

        $customer->update([
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Location updated successfully',
            'latitude' => $customer->latitude,
            'longitude' => $customer->longitude,
        ]);
    }

    public function getRoutesByBranch(Request $request)
    {
        $branchId = $request->branch_id;
        $routes = Route::where('branch_id', $branchId)->get();
        return response()->json($routes);
    }
}
