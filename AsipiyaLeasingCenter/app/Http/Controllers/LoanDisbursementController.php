<?php

namespace App\Http\Controllers;

use App\Models\CustomerLoan;
use App\Models\CustomerLeasing;
use App\Models\LeasingLoan;
use App\Models\Route;
use App\Models\Center;
use App\Models\Customer;
use App\Models\Group;
use App\Models\Product;
use App\Services\LoanScheduleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use DataTables;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\DisbursementChargesCategories;
use Yajra\DataTables\DataTables as YajraDataTables;

class LoanDisbursementController extends Controller
{
    public function index()
    {
        $routes = Route::where('branch_id', session('branch_id'))->get();
        $centers = Center::all();
        $customers = Customer::where('branch_id', session('branch_id'))->get();

        $settings = \App\Models\AppSettings::first();
        $allowedModes = $settings ? $settings->disbursement_transfer_mods : null;

        // Handle JSON string if not casted
        if (is_string($allowedModes)) {
            $allowedModes = json_decode($allowedModes, true);
        }

        // Normalize and clean
        if (is_array($allowedModes)) {
            $allowedModes = array_map(function ($mode) {
                return $mode === 'bank' ? 'bank_deposit' : $mode;
            }, $allowedModes);
        } else {
            $allowedModes = ['cash', 'bank_deposit'];
        }

        $disbursementCharges = DisbursementChargesCategories::all();

        return view('pages.LoanDisbursement.index', compact('routes', 'centers', 'customers', 'allowedModes', 'disbursementCharges'));
    }

    public function getData(Request $request)
    {
        $query = CustomerLeasing::with(['loan.route', 'loan.center', 'loan.group', 'loan.product', 'customer', 'vehicle'])
        ->where('status', 'pending-disburse');
            // ->whereHas('loan', function ($q) {
            //     $q->where('branch_id', session('branch_id'))
            //     ->where('loan_status', 'pending-disburse');
            // });
        // $query = CustomerLeasing::all();
        // dd($query->get());

        // Apply filters via the 'loan' relationship
        if ($request->route_id) {
            $query->whereHas('loan', function ($q) use ($request) {
                $q->where('route_id', $request->route_id);
            });
        }
        if ($request->center_id) {
            $query->whereHas('loan', function ($q) use ($request) {
                $q->where('center_id', $request->center_id);
            });
        }
        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        try {
            $users = collect((new \App\Services\AccountCenterService())->getSystemUsers());

            return YajraDataTables::of($query)
                ->addColumn('loan_no', function ($leasing) {
                    $loanNo = $leasing->loan->loan_no ?? $leasing->customer_leasing_loan_no ?? '-';
                    $vehicleInfo = '';
                    if ($leasing->vehicle) {
                        $vehicleInfo = ' <br><small class="text-muted">' . ($leasing->vehicle->registered_no ?? 'Unregistered') . ' | ' . ($leasing->vehicle->vehicleModel->vehicle_model_name ?? '') . '</small>';
                    }
                    return  $loanNo  ;
                })
                ->addColumn('customer_name', function ($leasing) {
                    return ($leasing->customer->first_name ?? '') . ' ' . ($leasing->customer->last_name ?? '');
                })
                ->editColumn('loan_amount', function ($leasing) {
                    return number_format($leasing->loan->loan_amount ?? 0, 2);
                })
                ->editColumn('disburse_amount', function ($leasing) {
                    return number_format($leasing->loan->disburse_amount ?? 0, 2);
                })
                ->editColumn('other_charges_total', function ($leasing) {
                    return number_format($leasing->loan->other_charges_total ?? 0, 2);
                })
                ->addColumn('customer_no', function ($leasing) {
                    return $leasing->customer->customer_code ?? '-';
                })
                ->addColumn('nic', function ($leasing) {
                    return $leasing->customer->new_nic ?? $leasing->customer->old_nic ?? '-';
                })
                ->addColumn('contact_no', function ($leasing) {
                    return $leasing->customer->contact_no ?? '-';
                })
                ->addColumn('issue_type', function ($leasing) {
                    return ($leasing->loan->bank_account_id ?? null) ? 'Transfer' : 'Cash';
                })
                ->addColumn('customer_bank', function ($leasing) {
                    $loan = $leasing->loan;
                    if ($loan && $loan->bank_account_id) {
                        $banks = $leasing->customer?->merged_bank_accounts ?? collect([]);
                        $selectedBank = $banks->firstWhere('idCustomers_Bank_Accounts', $loan->bank_account_id);
                        if ($selectedBank) {
                            return $selectedBank->bank_name . ' (' . $selectedBank->branch_name . ')';
                        }
                    }
                    return '-';
                })
                ->addColumn('customer_account_no', function ($leasing) {
                    $loan = $leasing->loan;
                    if ($loan && $loan->bank_account_id) {
                        $banks = $leasing->customer?->merged_bank_accounts ?? collect([]);
                        $selectedBank = $banks->firstWhere('idCustomers_Bank_Accounts', $loan->bank_account_id);
                        if ($selectedBank) {
                            return $selectedBank->account_no;
                        }
                    }
                    return '-';
                })
                ->addColumn('raw_customer_banks', function ($leasing) {
                    return json_encode($leasing->customer?->merged_bank_accounts ?? []);
                })
                ->addColumn('lending_officer', function ($leasing) {
                    return $leasing->loan->lending_officer_name ?? '-';
                })
                ->addColumn('credit_officer', function ($leasing) {
                    return $leasing->loan->recovery_officer_name ?? '-';
                })
                ->addColumn('action', function ($leasing) {
                    $banksData = htmlspecialchars(json_encode($leasing->customer?->merged_bank_accounts ?? []), ENT_QUOTES, 'UTF-8');
                    $loanId = $leasing->id;
                    $loanNo = $leasing->loan->loan_no ?? $leasing->customer_leasing_loan_no ?? '-';

                    return '<div class="d-flex gap-2 justify-content-center">
                            <button class="btn btn-primary btn-sm rounded-pill btn-action-pill disburse-btn" 
                                data-id="' . $loanId . '" 
                                title="Disburse Loan">
                                <i class="ri-check-line me-1"></i> Disburse
                            </button>
                            <button class="btn btn-info btn-sm rounded-pill btn-action-pill btn-change-payment" 
                                data-id="' . $loanId . '" 
                                data-bank-id="' . ($leasing->loan->bank_account_id ?? '') . '"
                                data-customer-id="' . ($leasing->customer_id ?? '') . '"
                                data-banks=\'' . $banksData . '\' 
                                title="Change Payment Type">
                                <i class="ri-bank-card-line me-1"></i> Payment
                            </button>
                            <button class="btn btn-danger btn-sm rounded-pill btn-action-pill btn-delete-loan" 
                                data-id="' . $loanId . '" 
                                data-loan-no="' . $loanNo . '"
                                title="Delete Loan">
                                <i class="ri-delete-bin-line me-1"></i> Delete
                            </button>
                            <a href="' . route('loan-disbursement.show', $loanId) . '" class="btn btn-light btn-sm rounded-pill btn-action-pill" title="View Details">
                                <i class="ri-eye-line me-1"></i> View
                            </a>
                        </div>';
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Throwable $th) {
            //throw $th;
            dd($th);
        }
    }

    public function changePaymentType(Request $request, $id)
    {
        $request->validate([
            'payment_type' => 'required|in:cash,bank_deposit',
            'bank_account_id' => 'required_if:payment_type,bank_deposit'
        ]);

        $leasing = CustomerLeasing::findOrFail($id);
        $loan = $leasing->loan;

        if ($request->payment_type === 'cash') {
            $loan->bank_account_id = null;
        } else {
            $loan->bank_account_id = $request->bank_account_id;
        }

        $loan->save();

        return response()->json(['success' => true, 'message' => 'Payment type updated successfully.']);
    }

    /**
     * Display the specified resource.
     */
    public function show($id, LoanScheduleService $scheduleService)
    {
        $leasing = CustomerLeasing::with([
            'customer',
            'loan.route',
            'loan.center',
            'loan.group',
            'loan.product',
            'guarantors.customer',
            'vehicle'
        ])->findOrFail($id);

        $loan = $leasing->loan;
        $schedule = [];

        // Use schedule service for preview
        $schedule = $scheduleService->generate(
            (float) ($loan->loan_amount ?? 0),
            (float) ($loan->interest_rate ?? 0),
            (float) ($loan->loan_period ?? 0),
            (int) ($loan->collection_duration ?? 0),
            $loan->first_collection_date,
            (int) ($loan->product_id ?? 0),
            $loan->product_item_id ?? null
        );

        return view('pages.LoanDisbursement.show', compact('leasing', 'loan', 'schedule'));
    }

    /**
     * Disburse the loan.
     */
    public function disburse($id)
    {
        try {
            $leasing = CustomerLeasing::findOrFail($id);
            $loan = $leasing->loan;
            // dd($leasing);

            if ($leasing->status !== 'pending-disburse') {
                return response()->json([
                    'success' => false,
                    'message' => 'This lease is not in a status that can be disbursed.'
                ], 400);
            }

            $currentUserId = user_data('idUser');

            // Update Leasing Loan status
            $loan->update([
                'loan_status' => 'active',
                'disbursed_date_time' => Carbon::now(),
                'disbursed_user' => $currentUserId,
                'updated_by' => $currentUserId
            ]);

            // Update CustomerLeasing status if needed
            $leasing->update([
                'status' => 'active'
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Lease disbursed successfully. Status updated to Active.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a loan (Soft Delete) with reason
     */
    public function deleteLoan(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        try {
            $leasing = CustomerLeasing::findOrFail($id);
            $loan = $leasing->loan;

            // Check if can be deleted
            if ($loan->loan_status === 'disbursed' || $loan->loan_status === 'active') {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete a lease that has already been disbursed or is active.'
                ], 400);
            }

            $currentUserId = user_data('idUser');

            $loan->update([
                'updated_by' => $currentUserId,
                'deleted_by' => $currentUserId,
                'deleted_reson' => $request->reason,
            ]);
            $loan->delete(); // Soft delete loan

            $leasing->update([
                'status' => 'deleted'
            ]);
            $leasing->delete(); // Soft delete leasing application

            return response()->json([
                'success' => true,
                'message' => 'Lease deleted successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error('[LoanDisbursementController] Delete Lease Failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete lease: ' . $e->getMessage()
            ], 500);
        }
    }

    public function loadCustomerBanks($id)
    {
        try {

            // 2. Load External Banks via Customer Model Attribute
            $customer = Customer::findOrFail($id);
            $merged = $customer->merged_bank_accounts;

            // Deduplicate by account number (stripping non-numeric for better matching)
            $uniqueBanks = $merged->unique(function ($item) {
                return preg_replace('/[^0-9]/', '', $item->account_no);
            })->values();

            return response()->json([
                'success' => true,
                'message' => 'Bank details loaded successfully',
                'item' => $uniqueBanks
            ], 200);
        } catch (\Exception $e) {
            Log::error('[LoanDisbursementController] Load Banks Failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load bank data: ' . $e->getMessage()
            ], 500);
        }
    }
}
