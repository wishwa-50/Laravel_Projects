<?php

namespace App\Services;

use App\Models\User;
use App\Models\CustomerLeasing;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class AccountCenterService
{
    protected $client;
    protected $baseUrl;

    public function __construct()
    {
        // Prioritize backend_url, fall back to url
        $this->baseUrl = config('services.account_center.backend_url') ?: config('services.account_center.url');
        // Ensure strictly rtrimmed base
        $this->baseUrl = rtrim($this->baseUrl, '/');

        $this->client = new Client([
            'timeout' => 30, // Increased timeout for external calls
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
        ]);
    }

    /**
     * Check if approval process is required
     */
    public function checkApprovalProcess($companyId, $approvalName, $asipiyaSoftware)
    {
        if (empty($this->baseUrl))
            return ['success' => false, 'message' => 'Base URL not configured'];

        try {
            $url = $this->baseUrl . '/api/approval/check-approval-process';

            $response = $this->client->get($url, [
                'query' => [
                    'companyId' => $companyId,
                    'approvalName' => $approvalName,
                    'asipiyaSoftware' => $asipiyaSoftware
                ],
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->getToken()
                ]
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            Log::error('[AccountCenter] Check Approval Failed: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Submit Universal Approval Request
     */
    public function submitApprovalRequest($payload)
    {
        if (empty($this->baseUrl))
            return ['success' => false, 'message' => 'Base URL not configured'];

        try {
            $url = $this->baseUrl . '/api/approval/submit-approval-request';

            $response = $this->client->post($url, [
                'json' => $payload,
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->getToken()
                ]
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            Log::error('[AccountCenter] Submit Approval Failed', [
                'error' => $e->getMessage(),
                'payload' => $payload
            ]);

            if ($e instanceof RequestException && $e->hasResponse()) {
                $body = json_decode($e->getResponse()->getBody()->getContents(), true);
                return $body ?? ['success' => false, 'message' => $e->getMessage()];
            }

            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Create Customer in Account Center
     */
    public function createCustomer($payload)
    {
        if (empty($this->baseUrl))
            return ['success' => false, 'message' => 'Base URL not configured'];

        try {
            $url = $this->baseUrl . '/api/customer/create-customer';
            if (isset($payload['data']['New_NIC'])) {
                $payload['data']['NIC'] = $payload['data']['New_NIC'];
            }
            // dd($payload);

            $response = $this->client->post($url, [
                'json' => $payload,
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->getToken()
                ]
            ]);

            // dd('payload at customer create',$response);


            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            // Log full error for debugging
            Log::error('[AccountCenter] Create Customer Failed', [
                'error' => $e->getMessage(),
                'payload' => $payload
            ]);

            // dd('paylload at customer create error',$e,'payload',$payload);

            // Attempt to return structured error if response available
            if ($e instanceof RequestException && $e->hasResponse()) {
                $body = json_decode($e->getResponse()->getBody()->getContents(), true);
                return $body ?? ['success' => false, 'message' => $e->getMessage()];
            }

            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Create Loan in Account Center
     */
    public function createLoan($payload)
    {
        if (empty($this->baseUrl))
            return ['success' => false, 'message' => 'Base URL not configured'];

        try {
            $url = $this->baseUrl . '/api/loan/create-loan';

            $response = $this->client->post($url, [
                'json' => $payload,
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->getToken()
                ]
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            // Log full error for debugging
            Log::error('[AccountCenter] Create Loan Failed', [
                'error' => $e->getMessage(),
                'payload' => $payload
            ]);

            // Attempt to return structured error if response available
            if ($e instanceof RequestException && $e->hasResponse()) {
                $body = json_decode($e->getResponse()->getBody()->getContents(), true);
                return $body ?? ['success' => false, 'message' => $e->getMessage()];
            }

            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Get Approval Requests with Approvals
     */
    public function getApprovalRequestsWithApprovals($params)
    {
        // $isLocal = true;

        // if ($isLocal) {
        //     $query = CustomerLeasing::where('status', 'draft');

        //     // Optionally filter by approval name if provided in params
        //     // Usually this is 'Loan Approval'

        //     $leasings = $query->get();

        //     $approvalRequests = $leasings->map(function ($leasing) {
        //         return [
        //             'idapproval_request' => $leasing->id,
        //             'id' => $leasing->id,
        //             'dateTime' => $leasing->created_at ? $leasing->created_at->toDateTimeString() : now()->toDateTimeString(),
        //             'approvalName' => 'Loan Approval',
        //             'status' => 0, // Pending
        //             'data' => array_merge($leasing->toArray(), [
        //                 'description' => 'Leasing Loan Approval: ' . ($leasing->customer_leasing_loan_no ?? 'N/A'),
        //                 'customer_id' => $leasing->customer_id,
        //             ]),
        //             'approvals' => [
        //                 [
        //                     'idapprovals' => 1000 + $leasing->id,
        //                     'canApprove' => true
        //                 ]
        //             ]
        //         ];
        //     });

        //     return [
        //         'success' => true,
        //         'approvalRequests' => $approvalRequests->toArray(),
        //         'pagination' => [
        //             'total' => $leasings->count()
        //         ]
        //     ];
        // }

        if (empty($this->baseUrl))
            return ['success' => false, 'message' => 'Base URL not configured'];

        try {
            $url = $this->baseUrl . '/api/approval/get-approval-requests-with-approvals';

            // dd($params);

            $response = $this->client->get($url, [
                'query' => $params,
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->getToken()
                ]
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            Log::error('[AccountCenter] Get Approval Requests Failed: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Get Single Approval Request
     */
    public function getApprovalRequest($approvalRequestId)
    {
        $isLocal = true; // Hardcoded for local development

        if ($isLocal) {
            $leasing = CustomerLeasing::with([
                'customer',
                'introducer',
                'vehicle.vehicleType',
                'vehicle.vehicleMake',
                'vehicle.vehicleModel',
                'vehicle.supplier',
                'vehicle.insuranceCompany',
                'loan.product',
                'guarantors',
                'pdcSecurity.chequeDetails',
                'chequeDefine.items',
                'crDocs',
            ])->find($approvalRequestId);

            if (!$leasing) {
                return ['success' => false, 'message' => 'Local record not found'];
            }

            $data = $leasing->toArray();
            $data['description'] = 'Leasing Loan Approval: ' . ($leasing->customer_leasing_loan_no ?? 'N/A');
            $data['customer_id'] = $leasing->customer_id;

            if ($leasing->customer) {
                $data['customer_details'] = [
                    'customer_no' => $leasing->customer->customer_code,
                    'name' => $leasing->customer->full_name,
                    'email' => $leasing->customer->email,
                    'contact_number' => $leasing->customer->contact_no,
                    'nic' => $leasing->customer->new_nic,
                    'address' => $leasing->customer->address,
                    'city' => $leasing->customer->city,
                ];
            }

            if ($leasing->introducer) {
                $data['introducers'] = [
                    [
                        'name' => $leasing->introducer->introducer_name ?? $leasing->introducer->name ?? 'N/A',
                        'nic' => $leasing->introducer->nic_no,
                        'contact' => $leasing->introducer->primary_contact,
                        'address' => $leasing->introducer->address_line_1,
                        'relationship' => $leasing->introducer->introducer_type ?? 'N/A',
                    ]
                ];
            }

            if ($leasing->vehicle) {
                $v = $leasing->vehicle;
                $data['vehicle_type_name'] = $v->vehicleType->type_name ?? 'N/A';
                $data['vehicle_make_name'] = $v->vehicleMake->make_name ?? 'N/A';
                $data['vehicle_model_name'] = $v->vehicleModel->model_name ?? 'N/A';
                $data['vehicle_status'] = $v->vehicle_status;
                $data['engine_cc'] = $v->engine_cc;
                $data['manufacturing_year'] = $v->manufacturing_year;
                $data['color_id'] = $v->color_id;
                $data['usage'] = $v->usage;
                $data['registered_no'] = $v->registered_no;
                $data['market_value'] = $v->market_value;
                $data['forced_sale_value'] = $v->forced_sale_value;

                if ($v->supplier) {
                    $data['supplier_name'] = $v->supplier->supplier_name;
                    $data['supplier_rno'] = $v->supplier->business_reg_no;
                }

                $data['insurance_details'] = [
                    'insurer_name' => $v->insuranceCompany->company_name ?? 'N/A',
                    'policy_no' => 'N/A',
                    'policy_type' => 'Comprehensive',
                    'insurance_premium' => $v->insurance_premium,
                    'insurance_start_date' => $v->insuarance_start_date,
                    'insurance_end_date' => $v->insuarance_expiry_date,
                    'beneficiary_details' => 'Asipiya Finance',
                ];

                $images = \App\Models\LeasingVehicleHasDocumentImage::where('leasing_vehicle_id', $v->id)->get();
                $data['vehicle_documents'] = $images->map(function ($img) {
                    return [
                        'name' => ucwords(str_replace('_', ' ', $img->image_type)),
                        'url' => $img->image_url
                    ];
                })->toArray();
            }

            if ($leasing->loan) {
                $l = $leasing->loan;
                $data['loan_amount'] = $l->loan_amount;
                $data['interest_rate'] = $l->interest_rate;
                $data['lease_period'] = $l->loan_period;
                $data['collection_duration'] = $l->loan_period;
                $data['installment_amount'] = $l->installment_amount;
                $data['product_name'] = $l->product->product_name ?? 'N/A';
                $data['payment_frequency'] = 'Monthly';
                $data['disbursement_date'] = $l->first_collection_date;
                $data['panelty_rate'] = 0;
                $data['other_charges_total'] = 0;
            }

            if ($leasing->guarantors && $leasing->guarantors->count() > 0) {
                $data['guarantor_details'] = $leasing->guarantors->map(function ($g) {
                    return [
                        'name' => $g->guarantor_name ?? $g->name ?? 'N/A',
                        'nic' => $g->guarantor_nic ?? $g->nic ?? 'N/A',
                        'contact_number' => $g->guarantor_contact ?? $g->contact_no ?? 'N/A',
                        'address' => $g->guarantor_address ?? $g->address ?? 'N/A',
                        'relationship' => $g->relationship ?? 'N/A',
                        'documents' => [],
                    ];
                })->toArray();
            }

            if ($leasing->pdcSecurity && $leasing->pdcSecurity->pdc_security_type === 'Cheque' && $leasing->pdcSecurity->chequeDetails) {
                $details = $leasing->pdcSecurity->chequeDetails;
                $data['pdc_cheques'] = [
                    [
                        'cheque_no' => $details->cheque_no,
                        'bank_name' => $details->bank_id ?? 'Bank',
                        'branch_name' => 'Branch',
                        'cheque_date' => $details->cheque_date,
                        'amount' => $leasing->chequeDefine->total_amount ?? 0,
                        'drawer_name' => $details->ownership,
                        'status' => $details->cheque_status,
                    ]
                ];
            }

            if ($leasing->chequeDefine) {
                $data['cheque_define'] = [
                    'template_name' => $leasing->chequeDefine->title,
                    'total_amount' => $leasing->chequeDefine->total_amount,
                    'balance_amount' => $leasing->chequeDefine->balance_amount,
                    'cheque_count' => $leasing->chequeDefine->items ? $leasing->chequeDefine->items->count() : 0,
                ];
            }

            return [
                'success' => true,
                'approvalRequest' => [
                    'idapproval_request' => $leasing->id,
                    'dateTime' => $leasing->created_at ? $leasing->created_at->toDateTimeString() : now()->toDateTimeString(),
                    'approvalName' => 'Loan Approval',
                    'data' => $data,
                    'approvals' => [
                        [
                            'idapprovals' => 1000 + $leasing->id,
                            'canApprove' => true
                        ]
                    ]
                ]
            ];
        }

        /*
        if (empty($this->baseUrl)) return ['success' => false, 'message' => 'Base URL not configured'];

        try {
            // Retrieve context data from user_data helper
            $company = user_data('company');
            $companyId = $company ? ($company['idCompany'] ?? null) : null;

            // Get current active branch from user_data
            $branchId = user_data('branch_id'); // Best guess for current selected branch
            if (!$branchId) {
                $b = user_data('branches');
                if ($b && is_array($b) && count($b) > 0) $branchId = $b[0]['idBranch'] ?? null;
            }

            $isHeadOffice = 'false';

            $url = $this->baseUrl . "/api/approval/get-approval-request-by-id/{$approvalRequestId}";

            $response = $this->client->get($url, [
                'query' => [
                    'companyId' => $companyId,
                    'branchId' => $branchId,
                    'isHeadOffice' => $isHeadOffice
                ],
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->getToken()
                ]
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            Log::error('[AccountCenter] Get Single Approval Request Failed: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
        */
    }

    /**
     * Approve or Reject Approval
     */
    public function approveOrRejectApproval($data)
    {
        if (empty($this->baseUrl))
            return ['success' => false, 'message' => 'Base URL not configured'];

        try {
            $url = $this->baseUrl . '/api/approval/approve-or-reject-approval';


            $response = $this->client->post($url, [
                'json' => $data,
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->getToken()
                ]
            ]);

            // dd($response);
            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            Log::error('[AccountCenter] Approve/Reject Failed: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Sync user details to Account Center
     *
     * @param User $user
     * @return array|null
     */
    public function syncUser(User $user)
    {
        if (empty($this->baseUrl)) {
            Log::warning('[AccountCenter] URL not configured. Skipping sync for User ID: ' . $user->id);
            return null;
        }

        try {
            // NOTE: original code posted to base URL directly? usually distinct endpoint
            // Assuming config url was the endpoint before, but now we use base.
            // If syncUser was checking `services.account_center.url` which WAS the endpoint, we might need to adjust.
            // Based on previous analysis, `url` was likely `.../api/sync-user` or similar but the code showed `$this->client->post($this->baseUrl`
            // Let's assume there is a specific endpoint for user sync if we are using a true base URL now.
            // However, to strictly preserve existing functionality if uncertain, we should be careful.
            // For this user refactor: the user didn't ask to change syncUser, but `baseUrl` changed semantically.
            // Let's try to infer: if baseUrl is now root, we need a path. 
            // If the previous code just posted to baseUrl, it implies baseUrl WAS the endpoint.
            // We'll leave it attempting to post to baseUrl for now to minimize regression unless we know the endpoint.
            // BUT, common sense says it probably needs an endpoint. 
            // *Wait*, looking at the previous file content: `config('services.account_center.url')` was used.
            // If that was `.../api/something`, then `post($this->baseUrl)` worked.
            // Now `baseUrl` is root. So we might need to append existing path segment if we knew it.
            // Since we don't, and this task is about Customers, let's just use the `url` config specifically for this method if needed, 
            // or better yet, assume the user might have set `url` to the root and `backend_url` to root too.
            // Let's stick to using the `url` config for syncUser specifically to be safe, while new methods use the calculated base.

            $legacyUrl = config('services.account_center.url');

            $payload = [
                'external_id' => $user->id,
                'email' => $user->email,
                'full_name' => $user->Full_Name,
                'designation' => $user->Designation,
                'epf_no' => $user->Epf_no,
                'nic' => $user->Nic,
                'tp' => $user->TP,
                'branch_id' => $user->branch_id,
                'status' => $user->Status,
            ];

            $response = $this->client->post($legacyUrl, [
                'json' => $payload
            ]);

            $responseData = json_decode($response->getBody()->getContents(), true);

            Log::info('[AccountCenter] User synced successfully.', [
                'user_id' => $user->id,
                'response' => $responseData
            ]);

            return $responseData;
        } catch (\Exception $e) {
            Log::error('[AccountCenter] Failed to sync user.', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    /**
     * Get Branch Credit Officers from Account Center
     */
    public function getBranchCreditOfficers($branchId, $exclude = null)
    {
        if (empty($this->baseUrl))
            return ['status' => false, 'message' => 'Base URL not configured', 'data' => []];

        try {
            $url = $this->baseUrl . "/api/microfinance/send-credit-officer-data-by-branch-id/{$branchId}";

            $response = $this->client->get($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . ($this->getToken() ?? session('auth_token'))
                ]
            ]);

            $data = json_decode($response->getBody()->getContents(), true);
            $officers = $data['creditOfficers'] ?? $data['data'] ?? [];

            // Filter out excluded IDs if provided
            if ($exclude) {
                if (is_string($exclude)) {
                    $exclude = explode(',', $exclude);
                }

                if (is_array($exclude)) {
                    $officers = array_filter($officers, function ($officer) use ($exclude) {
                        $id = $officer['idUser'] ?? $officer['id'] ?? null;
                        return !in_array($id, $exclude);
                    });
                    // Reset array keys after filtering
                    $officers = array_values($officers);
                }
            }

            return [
                'status' => true,
                'data' => $officers
            ];
        } catch (\Exception $e) {
            Log::error('[AccountCenter] Fetch Credit Officers Failed: ' . $e->getMessage());
            return [
                'status' => false,
                'message' => 'Failed to fetch officers: ' . $e->getMessage(),
                'data' => []
            ];
        }
    }

    /**
     * Get Individual System User Data by User ID
     */
    public function getUserData($userId)
    {
        if (empty($this->baseUrl) || !$userId)
            return null;

        try {
            $url = $this->baseUrl . "/api/microfinance/send-user-data-to-microfinance/{$userId}";

            $response = $this->client->get($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . ($this->getToken() ?? session('auth_token'))
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                return json_decode($response->getBody()->getContents(), true);
            }
        } catch (\Exception $e) {
            Log::error("[AccountCenter] Fetch User Data for {$userId} Failed: " . $e->getMessage());
        }

        return null;
    }

    /**
     * Get All System Users (Lending Officers) from Account Center
     */
    public function getSystemUsers()
    {
        if (empty($this->baseUrl))
            return [];

        // Try cache first
        if (\Illuminate\Support\Facades\Cache::has('all_users')) {
            return \Illuminate\Support\Facades\Cache::get('all_users');
        }

        try {
            $url = $this->baseUrl . "/api/microfinance/users-data-for-micro-finance";

            $response = $this->client->get($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . ($this->getToken() ?? session('auth_token'))
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                $data = json_decode($response->getBody()->getContents(), true);
                if (isset($data['users'])) {
                    \Illuminate\Support\Facades\Cache::put('all_users', $data['users'], now()->addMinutes(120));
                    return $data['users'];
                }
            }
        } catch (\Exception $e) {
            Log::error('[AccountCenter] Fetch System Users Failed: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Get Detailed Customer Data (Bank Accounts, Occupations, etc.) from Account Center
     */
    public function getCustomerExternalData($customerId)
    {
        if (empty($this->baseUrl))
            return ['success' => false, 'message' => 'Base URL not configured'];

        try {
            $url = $this->baseUrl . "/api/customer/get-customer-data-by-customer-id/{$customerId}";

            $response = $this->client->get($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . ($this->getToken() ?? session('auth_token'))
                ]
            ]);

            if ($response->getStatusCode() === 200) {
                return json_decode($response->getBody()->getContents(), true);
            }
        } catch (\Exception $e) {
            Log::error('[AccountCenter] Fetch Customer External Data Failed: ' . $e->getMessage());
        }

        return ['success' => false, 'message' => 'Failed to fetch customer data'];
    }

    /**
     * Update Customer in Account Center (Direct Update)
     */
    public function updateCustomer($payload, $accountCenterCusId)
    {
        if (empty($this->baseUrl))
            return ['success' => false, 'message' => 'Base URL not configured'];

        try {
            $url = $this->baseUrl . "/api/customer/update-customer/{$accountCenterCusId}";

            // Query parameters as per instructions
            $query = [
                'asipiyaSoftware' => 'microfinance',
                'companyId' => user_data('company')['idCompany'] ?? 1 // Default to 1 if not found
            ];

            $response = $this->client->put($url, [
                'query' => $query,
                'json' => $payload,
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->getToken()
                ]
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            Log::error('[AccountCenter] Update Customer Failed', [
                'error' => $e->getMessage(),
                'customerId' => $accountCenterCusId
            ]);

            if ($e instanceof RequestException && $e->hasResponse()) {
                $body = json_decode($e->getResponse()->getBody()->getContents(), true);
                return $body ?? ['success' => false, 'message' => $e->getMessage()];
            }

            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Save Customer Bank Account in Subsystem
     */
    public function saveCustomerBank($payload)
    {
        if (empty($this->baseUrl))
            return ['success' => false, 'message' => 'Base URL not configured'];

        try {
            $url = $this->baseUrl . '/api/subsystem/customer-bank-account';

            $response = $this->client->post($url, [
                'json' => $payload,
                'headers' => [
                    'Authorization' => 'Bearer ' . ($this->getToken() ?? session('auth_token'))
                ]
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            Log::error('[AccountCenter] Save Bank Failed', [
                'error' => $e->getMessage(),
                'payload' => $payload
            ]);

            if ($e instanceof RequestException && $e->hasResponse()) {
                $body = json_decode($e->getResponse()->getBody()->getContents(), true);
                return $body ?? ['success' => false, 'message' => $e->getMessage()];
            }

            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Grant a new access token using a refresh token
     */
    public function grantAccessToken($refreshToken)
    {
        if (empty($this->baseUrl))
            return ['success' => false, 'message' => 'Base URL not configured'];

        try {
            $url = $this->baseUrl . '/api/auth/grant-access-token';

            $response = $this->client->post($url, [
                'json' => [
                    'refreshToken' => $refreshToken
                ]
            ]);

            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            Log::error('[AccountCenter] Grant Access Token Failed', [
                'error' => $e->getMessage()
            ]);

            if ($e instanceof RequestException && $e->hasResponse()) {
                $body = json_decode($e->getResponse()->getBody()->getContents(), true);
                return $body ?? ['success' => false, 'message' => $e->getMessage()];
            }

            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function getToken()
    {
        // Check session first (standard for this app)
        if (session()->has('auth_token')) {
            return session('auth_token');
        }

        // Try to get token from request if in HTTP context
        $request = request();
        return $request->input('token') ?? $request->cookie('access_token') ?? $request->bearerToken();
    }
}
