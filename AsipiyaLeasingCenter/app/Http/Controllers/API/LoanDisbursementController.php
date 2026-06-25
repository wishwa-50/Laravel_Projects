<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\CustomerLoan;
use App\Models\LoanLogs;
use Carbon\Carbon;

class LoanDisbursementController extends Controller
{
    /**
     * GET /api/loans/for-disbursement
     * 
     * Handles retrieving loans ready for disbursement.
     */
    public function forDisbursement(Request $request)
    {
        $limit = (int) $request->query('limit', 200);
        $search = $request->query('search');
        $targetBranchId = $request->query('targetBranchId');
        $branchIds = $request->query('branchIds');

        $query = CustomerLoan::with(['customer', 'product'])
            ->where('loan_status', 'pending-disburse');

        if ($targetBranchId) {
            $query->where('branch_id', $targetBranchId);
        } elseif ($branchIds) {
            $ids = explode(',', $branchIds);
            $query->whereIn('branch_id', $ids);
        } else {
            // Default to the user's current branch if no filter provided
            $branchId = (int) $request->attributes->get('branch_id');
            if ($branchId) {
                $query->where('branch_id', $branchId);
            }
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('loan_no', 'LIKE', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('First_Name', 'LIKE', "%{$search}%")
                            ->orWhere('Last_Name', 'LIKE', "%{$search}%")
                            ->orWhere('Nic', 'LIKE', "%{$search}%");
                    });
            });
        }

        $loans = $query->with(['otherCharges', 'customer'])->paginate($limit);

        $transformedItems = $loans->getCollection()->map(function ($loan) {
            return [
                'saving_collection_type' => $loan->product->saving_collection_type,
                'saving_amount' => $loan->product->saving_amount,
                'disburse_amount' => $loan->disburse_amount,
                'other_charges_on_disburse' => $loan->other_charges_on_disburse,
                'loan_amount' => $loan->loan_amount,
                'loan_id'       => $loan->id,
                'loan_no'         => $loan->loan_no,
                'bank_account_id' => $loan->bank_account_id,
                'chargs'          => $loan->otherCharges->map(function ($charge) {
                    return [
                        'description' => $charge->description,
                        'amount'      => $charge->amount,
                        'deduction_type' => $charge->deduction_type
                    ];
                }),
                'customer__id'    => $loan->customer->acc_center_cus_id ?? null,
                'branch'          => $loan->branch_id,
            ];
        });

        $loans->setCollection($transformedItems);

        return response()->json($loans);
    }

    /**
     * POST /api/loans/disburse-callback
     * 
     * Handles the callback from Account Center after Preparing for Disbursement.
     */
    public function disburseCallback(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'bankAccountId' => 'nullable|numeric',
            'microfinanceLoanId' => 'required|numeric',
            'amount' => 'required|numeric',
            'customerId' => 'required|numeric',
            'type' => 'required|string',
            'description' => 'required|string',
            'userId' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {

            $loan = CustomerLoan::with(['customer', 'route', 'center', 'group', 'product'])
                ->where('id', $request->microfinanceLoanId)
                ->first();

            if (!$loan) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Loan not found'
                ], 422);
            }

            // Update status as requested

            $loan->update([
                'loan_status' => 'active',
                'disbursed_date_time' => Carbon::now(),
                'disbursed_user' => $request?->userId,
            ]);

            // Add Loan Log
            LoanLogs::create([
                'customer_loan_id' => $loan->id,
                'date_time' => Carbon::now(),
                'type' => 'Disburse',
                'description' => 'Loan Disbursed. Status updated to active.',
                'amount' => $request->amount,
            ]);

            // Sync calculated fields to ensure balance integrity
            $loan->syncCalculatedFields();

            // Log activity using Spatie Activitylog
            activity()
                ->performedOn($loan)
                ->withProperties($request->all())
                ->log('Loan Disbursed via API callback.');

            return response()->json([
                'status' => 'success',
                'message' => 'Loan status updated to active',
                'loan' => $loan
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'An error occurred while updating the loan',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
