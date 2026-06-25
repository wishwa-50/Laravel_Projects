<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AccountCenterService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerLoanController;
use App\Models\User;
use App\Models\Customer;
use App\Models\Product;


class UniversalApprovalController extends Controller
{
    protected $accountCenterService;
    protected $loanScheduleService;

    public function __construct(AccountCenterService $accountCenterService, \App\Services\LoanScheduleService $loanScheduleService)
    {
        $this->accountCenterService = $accountCenterService;
        $this->loanScheduleService = $loanScheduleService;
    }

    /**
     * Display Pending Approvals
     */
    /**
     * Display Pending Approvals
     */
    public function pending(Request $request)
    {
        $branchId = (int) session('branch_id');
        $companyData = user_data('company');
        $companyId = is_array($companyData) ? ($companyData['idCompany'] ?? 0) : 0;
        $asipiyaSoftware = 'microfinance';
        // Check if user is head office or has special privileges to define $isHeadOffice
        $isHeadOffice = session('head_branch') == session('branch_id') ? 1 : 0;

        $params = [
            'branchId' => $branchId,
            'companyId' => $companyId,
            'asipiyaSoftware' => $asipiyaSoftware,
            'isHeadOffice' => $isHeadOffice,
            'statusFilter' => 'pending',
            'page' => ($request->input('start', 0) / $request->input('length', 10)) + 1,
            'limit' => $request->input('length', 10),
            'source' => 'subsystem',
            'approvalName' => $request->input('approval_name'),
        ];

        if ($request->ajax()) {
            $response = $this->accountCenterService->getApprovalRequestsWithApprovals($params);
            // dd($response);

            $data = $response['approvalRequests'] ?? [];

            // Enrich data with local Customer Details
            foreach ($data as &$row) {
                if (!empty($row['data']['customer_id'])) {
                    $customerId = $row['data']['customer_id'];
                    $customerObj = \App\Models\Customer::find($customerId);
                    if ($customerObj) {
                        $row['data']['customer_details'] = [
                            'customer_no' => $customerObj->customer_code,
                            'name' => $customerObj->full_name,
                            'email' => $customerObj->email,
                            'contact_number' => $customerObj->contact_no,
                            'nic' => $customerObj->new_nic,
                            'address' => $customerObj->address,
                            'city' => $customerObj->city,
                        ];
                    }
                }
            }

            unset($row);

            $pagination = $response['pagination'] ?? [];
            $total = $pagination['total'] ?? count($data);

            return \Yajra\DataTables\Facades\DataTables::of($data)
                ->setTotalRecords($total)
                ->skipPaging() // API handles pagination
                ->addIndexColumn()
                ->editColumn('dateTime', function ($row) {
                    return \Carbon\Carbon::parse($row['dateTime'])->format('Y-m-d H:i');
                })
                ->addColumn('approval_name', function ($row) {
                    return '<span class="badge bg-info">' . ($row['approvalName'] ?? 'N/A') . '</span>';
                })
                ->addColumn('description', function ($row) {
                    $data = $row['data'] ?? [];
                    if (isset($data['description'])) {
                        return $data['description'];
                    } elseif (isset($data['Full_Name'])) {
                        return $data['Full_Name'] . ' (User)';
                    } elseif (isset($data['customer_data']['First_Name'])) {
                        return $data['customer_data']['First_Name'] . ' (Customer)';
                    }
                    return 'N/A';
                })
                ->addColumn('action', function ($row) {
                    $canApprove = false;
                    $approvalId = null;
                    
                    foreach ($row['approvals'] as $app) {
                        if (isset($app['canApprove']) && $app['canApprove'] === true) {
                            $canApprove = true;
                            $approvalId = $app['idapprovals'];
                            break;
                        }
                    }

                    // View Details
                    $viewBtn = '<button type="button" class="btn btn-info btn-sm rounded-pill me-1" onclick="viewDetails(' . ($row['idapproval_request'] ?? $row['id'] ?? 0) . ')" title="View Details"><i class="ri-eye-line"></i> View</button>';

                    $approveBtn = '';
                    $rejectBtn = '';

                    if ($canApprove && $approvalId) {
                        // Approve
                        $approveBtn = '<button type="button" class="btn btn-success btn-sm rounded-pill me-1 btn-action" onclick="approveRequest(' . $approvalId . ')" title="Approve"><i class="ri-check-line"></i> Approve</button>';
                        // Reject
                        $rejectBtn = '<button type="button" class="btn btn-danger btn-sm rounded-pill btn-action" onclick="rejectRequest(' . $approvalId . ')" title="Reject"><i class="ri-close-line"></i> Reject</button>';
                    }

                    return '<div class="d-flex justify-content-end">' . $viewBtn . $approveBtn . $rejectBtn . '</div>';
                })
                ->addColumn('status', function ($row) {
                    $status = $row['status'] ?? 0;
                    if ($status == 0) {
                        return '<span class="badge bg-warning text-uppercase">Pending</span>';
                    }
                    return '<span class="badge bg-secondary text-uppercase">Other</span>';
                })
                ->rawColumns(['approval_name', 'action', 'status'])
                ->make(true);
        }

        return view('pages.UniversalApproval.pending');
    }

    /**
     * Display Approval History
     */
    public function history(Request $request)
    {
        $branchId = session('branch_id');
        $companyId = session('company_id') ?? 1;
        $asipiyaSoftware = 'microfinance';
        $isHeadOffice = session('head_branch') == session('branch_id');

        $statusFilter = $request->input('status', 'approved'); // Default to approved, or 'all' if supported

        $params = [
            'branchId' => $branchId,
            'companyId' => $companyId,
            'asipiyaSoftware' => $asipiyaSoftware,
            'source' => 'subsystem',
            'isHeadOffice' => $isHeadOffice,
            'isHeadOffice' => $isHeadOffice,
            'statusFilter' => $statusFilter, // 'approved', 'rejected'
            'page' => ($request->input('start', 0) / $request->input('length', 10)) + 1,
            'limit' => $request->input('length', 10),
            'approvalName' => $request->input('approval_name'),
        ];

        if ($request->ajax()) {
            $response = $this->accountCenterService->getApprovalRequestsWithApprovals($params);
            $data = $response['approvalRequests'] ?? [];
            $pagination = $response['pagination'] ?? [];
            $total = $pagination['total'] ?? count($data);

            return \Yajra\DataTables\Facades\DataTables::of($data)
                ->setTotalRecords($total)
                ->skipPaging()
                ->addIndexColumn()
                ->editColumn('dateTime', function ($row) {
                    return \Carbon\Carbon::parse($row['dateTime'])->format('Y-m-d H:i');
                })
                ->addColumn('action', function ($row) {
                    $btn = '<div class="btn-group" role="group">';
                    $btn .= '<button type="button" class="btn btn-info btn-sm btn-view-details" data-data=\'' . json_encode($row['data']) . '\' title="View Details"><i class="ri-eye-line"></i></button>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->addColumn('status', function ($row) {
                    $color = $row['status'] == 'Approved' ? 'bg-success' : ($row['status'] == 'Rejected' ? 'bg-danger' : 'bg-secondary');
                    return '<span class="badge ' . $color . ' text-uppercase">' . $row['status'] . '</span>';
                })
                ->rawColumns(['action', 'status'])
                ->make(true);
        }

        return view('pages.UniversalApproval.history');
    }

    /**
     * Show Approval Details
     */
    public function show($id)
    {
        $response = $this->accountCenterService->getApprovalRequest($id);

        if (isset($response['success']) && !$response['success']) {
            return response()->json(['error' => $response['message'] ?? 'Failed to fetch details'], 500);
        }

        // Generate dynamic schedule if loan data is available
        // Work with a reference or explicit reassignment to ensure 'approvalRequest.data' is updated
        $approvalRequestData = $response['approvalRequest']['data'] ?? [];

        // Recover Product ID if missing but Code exists
        if (!isset($approvalRequestData['product_id']) && isset($response['approvalRequest']['product_code'])) {
            $prod = \App\Models\Product::where('product_code', $response['approvalRequest']['product_code'])->first();
            if ($prod) {
                $approvalRequestData['product_id'] = $prod->id;
            }
        }

        // Recover Customer ID if missing but No exists
        if (!isset($approvalRequestData['customer_id'])) {
            if (isset($approvalRequestData['customer_no'])) {
                $cust = \App\Models\Customer::where('customer_code', $approvalRequestData['customer_no'])->first();
                if ($cust) {
                    $approvalRequestData['customer_id'] = $cust->id;
                }
            } elseif (isset($approvalRequestData['acc_center_cus_id'])) {
                $cust = \App\Models\Customer::where('acc_center_cus_id', $approvalRequestData['acc_center_cus_id'])->first();
                if ($cust) {
                    $approvalRequestData['customer_id'] = $cust->id;
                }
            }
        }

        if (isset($approvalRequestData['loan_amount']) && isset($approvalRequestData['product_id'])) {
            $schedule = $this->loanScheduleService->generate(
                (float) ($approvalRequestData['loan_amount'] ?? 0),
                (float) ($approvalRequestData['interest_rate'] ?? 0),
                (float) ($approvalRequestData['loan_period'] ?? 0),
                (int) ($approvalRequestData['collection_period'] ?? $approvalRequestData['collection_duration'] ?? 0),
                $approvalRequestData['first_collection_date'] ?? null,
                (int) $approvalRequestData['product_id'],
                $approvalRequestData['product_item_id'] ?? null
            );
            $response['generated_schedule'] = $schedule;
        }

        // --- FETCH RELATED NAMES (Route, Center, Group) ---
        if (isset($approvalRequestData['route_id'])) {
            $route = \App\Models\Route::find($approvalRequestData['route_id']);
            if ($route) {
                $approvalRequestData['route_name'] = $route->route_name;
            }
        }
        if (isset($approvalRequestData['center_id'])) {
            $center = \App\Models\Center::find($approvalRequestData['center_id']);
            if ($center) {
                $approvalRequestData['center_name'] = $center->center_name . ' (' . $center->center_code . ')';
            }
        }
        if (isset($approvalRequestData['groups_id'])) {
            $group = \App\Models\Group::find($approvalRequestData['groups_id']);
            if ($group) {
                $approvalRequestData['group_name'] = $group->name . ' (' . $group->group_code . ')';
            }
        }

        // 2. Product & Item Details
        if (isset($approvalRequestData['product_id'])) {
            $product = \App\Models\Product::find($approvalRequestData['product_id']);
            if ($product) {
                $approvalRequestData['product_name'] = $product->product_name;
                $approvalRequestData['product_code'] = $product->product_code;
                $approvalRequestData['interest_method'] = $product->interest_method;
            }
        }

        // Product Item Details
        if (isset($approvalRequestData['product_item_id'])) {
            $item = \App\Models\ProductHasItem::find($approvalRequestData['product_item_id']);
            if ($item) {
                $approvalRequestData['product_item_name'] = $item->product_item_name;
                $approvalRequestData['penalty_rate'] = $item->penalty_percentage;
                $approvalRequestData['panelty_rate'] = $item->penalty_percentage;
            }
        }

        // 3. Resolve Loan Number Placeholders
        if (isset($approvalRequestData['loan_no']) && strpos($approvalRequestData['loan_no'], '@') !== false) {
            $loanNo = $approvalRequestData['loan_no'];

            if (isset($approvalRequestData['center_id'])) {
                $center = \App\Models\Center::find($approvalRequestData['center_id']);
                if ($center) {
                    $loanNo = str_replace('@Center_No@', $center->center_code ?? $center->id, $loanNo);
                }
            }
            if (isset($approvalRequestData['groups_id'])) {
                $group = \App\Models\Group::find($approvalRequestData['groups_id']);
                if ($group) {
                    $loanNo = str_replace('@Group_No@', $group->group_code ?? $group->id, $loanNo);
                }
            }
            if (isset($approvalRequestData['loan_cycle'])) {
                $loanNo = str_replace('@Loan_Count@', $approvalRequestData['loan_cycle'], $loanNo);
            }
            $approvalRequestData['loan_no_resolved'] = $loanNo;
        }

        // 4. Disbursement Date
        if (empty($approvalRequestData['disbursement_date'])) {
            $created = $response['approvalRequest']['dateTime'] ?? null; // Use dateTime from root if available
            if ($created) {
                $approvalRequestData['disbursement_date_estimated'] = \Carbon\Carbon::parse($created)->format('Y-m-d');
            }
        }

        // 5. Customer Details
        if (isset($approvalRequestData['customer_id'])) {
            $customer = \App\Models\Customer::find($approvalRequestData['customer_id']);
            if ($customer) {
                $approvalRequestData['customer_details'] = [
                    'customer_no' => $customer->customer_code,
                    'name' => $customer->full_name,
                    'email' => $customer->email,
                    'contact_number' => $customer->contact_no,
                    'nic' => $customer->new_nic,
                    'address' => $customer->address,
                    'city' => $customer->city,
                    'status' => $customer->status ?? 'Active',
                ];
            }
        }

        // 6. Enrich Guarantor Details
        if (isset($approvalRequestData['guarantors']) && is_array($approvalRequestData['guarantors'])) {
            $enrichedGuarantors = [];
            foreach ($approvalRequestData['guarantors'] as $g) {
                $gData = $g;
                if (isset($g['customer_id'])) {
                    $gCus = \App\Models\Customer::find($g['customer_id']);
                    if ($gCus) {
                        $gData['name'] = $gCus->full_name;
                        $gData['nic'] = $gCus->new_nic;
                        $gData['contact_number'] = $gCus->contact_no;
                        $gData['address'] = $gCus->address;
                    }
                }
                $enrichedGuarantors[] = $gData;
            }
            $approvalRequestData['guarantor_details'] = $enrichedGuarantors;
        }

        // CRITICAL: Assign back the enriched data to the response structure the frontend expects
        if (isset($response['approvalRequest'])) {
            $response['approvalRequest']['data'] = $approvalRequestData;
        } else {
            // Fallback if structure is different
            $response['data'] = $approvalRequestData;
        }

        // --- INTEGRATE LoanView.blade.php FOR LOAN APPROVALS ---
        if (strtoupper($response['approvalRequest']['approvalName'] ?? '') === 'LOAN APPROVAL') {
            $loanData = $approvalRequestData;

            // Mock CustomerLoan object for the Blade view
            $loan = new \App\Models\CustomerLoan();
            $loan->forceFill([
                'idCustomer_Loan' => 0,
                'loan_no' => $loanData['loan_no'] ?? 'PENDING',
                'Loan_No' => $loanData['loan_no'] ?? 'PENDING',
                'loan_amount' => $loanData['loan_amount'] ?? 0,
                'Amount' => $loanData['loan_amount'] ?? 0,
                'total_loan_amount' => $loanData['total_loan_amount'] ?? 0,
                'Total_Loan_Amount' => $loanData['total_loan_amount'] ?? 0,
                'interest_rate' => $loanData['interest_rate'] ?? 0,
                'Interest_Rate' => $loanData['interest_rate'] ?? 0,
                'panelty_rate' => $loanData['penalty_rate'] ?? 0,
                'Panalty_Rate' => $loanData['penalty_rate'] ?? 0,
                'interest_amount' => $loanData['interest_amount'] ?? 0,
                'Interest_Amount' => $loanData['interest_amount'] ?? 0,
                'installment_amount' => $loanData['installment_amount'] ?? 0,
                'Installment_Amount' => $loanData['installment_amount'] ?? 0,
                'collection_period_type' => $loanData['collection_period_type'] ?? '-',
                'loan_status' => $loanData['loan_status'] ?? 0,
                'Status' => $loanData['loan_status'] ?? 0,
                'created_at' => $response['approvalRequest']['dateTime'] ?? now(),
                'Customer_idCustomer' => $loanData['customer_id'] ?? 0,
                'User_idUser' => $response['approvalRequest']['userid'] ?? 0,
                'capital_balance' => $loanData['loan_amount'] ?? 0,
                'interest_balance' => $loanData['interest_amount'] ?? 0,
                'total_balance' => $loanData['total_loan_amount'] ?? 0,
                'total_paid_amount' => 0,
                'total_panalty_amount' => 0,
                'panalty_balance' => 0,
                'saving_amount' => $loanData['saving_amount'] ?? 0,
                'Saving_Amount' => $loanData['saving_amount'] ?? 0,
                'additional_charges_balance' => 0,
                'arrears_amount' => 0,
            ]);

            // --- Prepare Data for Modern V2 Layout ---
            $customerData = [
                'id' => $loanData['customer_id'] ?? 0,
                'name' => ($loanData['customer_first_name'] ?? '') . ' ' . ($loanData['customer_last_name'] ?? ''),
                'nic' => $loanData['customer_details']['nic'] ?? 'N/A',
                'contact' => $loanData['customer_details']['contact_number'] ?? 'N/A',
                'email' => $loanData['customer_details']['email'] ?? '-',
                'image' => asset('assets/images/users/user-dummy-img.jpg'),
                'acc_center_cus_id' => $loanData['acc_center_cus_id'] ?? null,
                'dob' => $loanData['customer_details']['dob'] ?? null,
                'gender' => $loanData['customer_details']['gender'] ?? 'N/A',
                'route' => $loanData['route_name'] ?? 'N/A',
                'center' => $loanData['center_name'] ?? 'N/A',
                'total_savings' => number_format($loanData['saving_amount'] ?? 0, 2),
            ];

            $productData = [
                'loan_period' => ($loanData['loan_period'] ?? 0) . ' ' . ($loanData['loan_period_type'] ?? ''),
                'interest_rate' => ($loanData['interest_rate'] ?? 0) . '% ' . ($loanData['interest_period_type'] ?? ''),
            ];

            $loanSummary = [
                'loan_stock' => number_format($loanData['loan_amount'] ?? 0, 2),
                'interest_amount' => number_format($loanData['interest_amount'] ?? 0, 2),
                'total_panalty_amount' => '0.00',
                'paid_panalty_amount' => '0.00',
                'panalty_balance' => '0.00',
                'interest_balance' => number_format($loanData['interest_amount'] ?? 0, 2),
                'total_outstanding' => number_format($loanData['total_loan_amount'] ?? 0, 2),
            ];

            // Re-map $loan model properties for consistency with template
            $loan->loan_no = $loanData['loan_no'] ?? 'PENDING';
            $loan->repayment_rate = '0.00%';
            $loan->loan_status = 'PENDING';
            $loan->created_date_time = $response['approvalRequest']['dateTime'] ?? now();
            $loan->capital_balance = $loanData['loan_amount'] ?? 0;
            $loan->total_paid_amount = 0;
            $loan->total_loan_balance = $loanData['total_loan_amount'] ?? 0;
            $loan->arrears_amount = 0;
            $loan->total_loan_amount = $loanData['total_loan_amount'] ?? 0;
            $loan->maturity_date = $loanData['maturity_date'] ?? now();
            $loan->lending_officer_name = $loanData['lending_officer_name'] ?? 'Unknown';
            $loan->recovery_officer_name = $loanData['recovery_officer_name'] ?? 'Unknown';
            $loan->created_by_name = $loanData['created_by_name'] ?? 'Unknown';
            $loan->disbursed_by_name = 'Pending';
            $loan->installment_count = $loanData['installment_count'] ?? 0;
            $loan->paid_installments = 0;
            $loan->unpaid_installments = $loanData['installment_count'] ?? 0;
            $loan->future_installments = $loanData['installment_count'] ?? 0;
            $loan->loan_type = $loanData['loan_type'] ?? 'N/A';
            $loan->product_name = $loanData['product_name'] ?? 'N/A';
            $loan->product_item_name = $loanData['product_item_name'] ?? 'N/A';
            $loan->interest_method = $loanData['interest_method'] ?? 'N/A';
            $loan->collection_period_type = $loanData['collection_period_type'] ?? 'N/A';
            $loan->collection_duration = $loanData['collection_duration'] ?? 0;
            $loan->collection_day = $loanData['collection_day'] ?? null;
            $loan->first_collection_date = $loanData['first_collection_date'] ?? 'N/A';
            $loan->panelty_rate = $loanData['penalty_rate'] ?? 0;
            $loan->panelty_method = $loanData['penalty_method'] ?? 'N/A';
            $loan->panelty_start_after_days = $loanData['penalty_start_after_days'] ?? 0;
            $loan->saving_acount_status = ($loanData['saving_acount_status'] ?? 0) == 1 ? 'active' : 'inactive';
            $loan->documents = [];

            // Mock installments
            $schedule = $response['generated_schedule'] ?? [];
            $scheduleRows = collect($schedule)->map(function ($item) {
                return [
                    'no' => $item['no'],
                    'due_date' => $item['due_date'],
                    'collection_date' => $item['collection_date'],
                    'penalty_date' => '-',
                    'installment_amount' => number_format($item['total_due'], 2),
                    'capital' => number_format($item['capital'], 2),
                    'interest' => number_format($item['interest'], 2),
                    'saving' => number_format($item['saving'], 2),
                    'add_charges' => number_format($item['charges'], 2),
                    'penalty' => '0.00',
                    'total_payable' => number_format($item['total_due'], 2),
                    'paid' => '0.00',
                    'add_charge_bal' => number_format($item['charges'], 2),
                    'penalty_balance' => '0.00',
                    'penalty_bal' => '0.00',
                    'interest_balance' => number_format($item['interest'], 2),
                    'interest_bal' => number_format($item['interest'], 2),
                    'capital_balance' => number_format($item['capital'], 2),
                    'capital_bal' => number_format($item['capital'], 2),
                    'saving_balance' => number_format($item['saving'], 2),
                    'saving_bal' => number_format($item['saving'], 2),
                    'total_balance' => number_format($item['total_due'], 2),
                    'total_bal' => number_format($item['total_due'], 2),
                    'payment_rate' => '0%',
                    'repayment_status' => '0.00',
                    'status' => 'Pending'
                ];
            })->toArray();

            $guarantors = collect($loanData['guarantor_details'] ?? [])->map(function ($g) {
                return [
                    'id' => $g['customer_id'] ?? null,
                    'name' => $g['name'] ?? 'N/A',
                    'nic' => $g['nic'] ?? '-',
                    'contact' => $g['contact_number'] ?? '-',
                    'ongoing_loans' => '0',
                    'repayment_rate' => '0%',
                    'image' => asset('assets/images/users/user-dummy-img.jpg'),
                    'type' => $g['type'] ?? 'N/A',
                    'acc_center_cus_id' => $g['acc_center_cus_id'] ?? null,
                ];
            })->toArray();

            $otherChargesList = collect($loanData['other_charges'] ?? [])->map(function ($oc) {
                return [
                    'description'   => $oc['description'] ?? 'N/A',
                    'deduction_type' => ucwords(str_replace('_', ' ', $oc['deduction_type'] ?? '')),
                    'amount'        => number_format($oc['amount'] ?? 0, 2),
                ];
            });

            $officerInfo = [
                'lending_officer' => $loanData['lending_officer_name'] ?? 'Unknown',
                'current_credit_officer' => $loanData['recovery_officer_name'] ?? $loanData['collecting_officer_name'] ?? 'Unknown'
            ];

            $viewData = [
                'id' => 0,
                'loan' => $loan,
                'customerData' => $customerData,
                'productData' => $productData,
                'loanSummary' => $loanSummary,
                'scheduleRows' => $scheduleRows,
                'paymentHistory' => [],
                'guarantors' => $guarantors,
                'officerInfo' => $officerInfo,
                'officerHistory' => [],
                'otherChargesList' => $otherChargesList,
                'loanLogs' => [],
                'paymentDetailRows' => [],
                'exists' => false,
                'loanHeader' => [
                    'number' => $loanData['loan_no'] ?? 'PENDING',
                    'repayment_rate' => '0.00%',
                    'status' => 'PENDING',
                ],
            ];

            $response['html'] = view('pages.Loans.ViewLoanFull', array_merge($viewData, ['layout' => 'layout.empty']))->render();
        }

        // Return the Modified Response
        return response()->json($response);
    }


    /**
     * Handle Approve / Reject Actions
     */
    public function action(Request $request)
    {
        $request->validate([
            'approvalId'    => 'required|integer',
            'responseType'  => 'required|in:approved,rejected,rollback',
            'comment'       => 'nullable|string',
        ]);

        $data = [
            'approvalId'    => (int) $request->approvalId,
            'responseType'  => $request->responseType,
            'comment'       => $request->comment,
        ];

        $result = $this->accountCenterService->approveOrRejectApproval($data);
        Log::info($result);

        if (empty($result['success'])) {
            return response()->json([
                'success' => false,
                'message' => $result['message'] ?? 'Action failed.'
            ], 400);
        }

        // ✅ If final & fully approved -> execute subsystem (your undo)
        $approved = (($result['responseType'] ?? '') === 'approved');
        $isFinal  = !empty($result['isFinalApproval']);
        $isFully  = !empty($result['isFullyApproved']);

        if ($approved && $isFinal && $isFully) {

            $payload = $result['data'] ?? [];

            if (($payload['action'] ?? '') === 'PAYMENT_UNDO') {

                $paymentId = (int)($payload['payment_id'] ?? 0);
                if ($paymentId <= 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Approved, but payment_id missing in approval data.',
                        'data'    => $result
                    ], 422);
                }

                // ✅ Make sure undoPayment gets correct session values
                session([
                    'branch_id' => (int)($payload['branch_id'] ?? session('branch_id')),
                    'user_id'   => (int)($payload['requested_by_userId'] ?? session('user_id')),
                ]);

                // ✅ Call undoPayment but bypass approval to avoid loop
                $undoReq = Request::create('/internal/undo', 'POST', [
                    'reason'          => (string)($payload['reason'] ?? ''),
                    '__skip_approval' => 1,
                ]);

                /** @var CustomerPaymentsController $paymentsCtrl */
                $paymentsCtrl = app(CustomerPaymentsController::class);

                $undoResponse = $paymentsCtrl->undoPayment($undoReq, $paymentId);
                $undoJson = method_exists($undoResponse, 'getData') ? $undoResponse->getData(true) : $undoResponse;

                return response()->json([
                    'success' => true,
                    'message' => 'Approval handled successfully and payment undo executed.',
                    'data'    => $result,
                    'undo'    => $undoJson,
                ]);
            }
        }

        // default: just return the approval result (rejected / rollback / not final)
        return response()->json([
            'success' => true,
            'message' => 'Action handled successfully.',
            'data'    => $result
        ]);
    }

    /**
     * Common Callback Endpoint for Finalized Approvals
     * POST /api/universal-approval/callback
     */
    public function handleCallback(Request $request)
    {

        $approvalName = trim($request->input('approvalName'));
        $data = $request->input('data');

        Log::info('Universal Approval Callback Received', array_merge($request->all(), ['normalized_approval_name' => $approvalName]));

        if (!$approvalName) {
            return response()->json(['success' => false, 'message' => 'Missing approvalName'], 400);
        }

        // Dispatch based on Approval Name
        try {
            switch (strtoupper($approvalName)) {
                case 'LOAN APPROVAL':
                case 'LOAN_APPROVAL':
                    return app(CustomerLoanController::class)->createFromApproval($request);

                case 'LOAN RESCHEDULE':
                case 'LOAN_RESCHEDULE':
                    Log::info("Loan Reschedule not implemented yet");
                    return response()->json(['success' => true, 'message' => 'Handler not implemented yet']);

                default:
                    Log::warning("Unknown Approval Name in Callback: '$approvalName'");
                    return response()->json(['success' => false, 'message' => 'Unknown approval type'], 400);
            }
        } catch (\Exception $e) {
            Log::error("Callback Handler Failed [$approvalName]: " . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Internal processing error: ' . $e->getMessage()], 500);
        }
    }
}
