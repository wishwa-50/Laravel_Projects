<?php

namespace App\Http\Controllers;

use App\Models\LoanOtherCharges;
use App\Models\CustomerLoan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanOtherChargeController extends Controller
{
    /**
     * Store a newly created charge in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_loan_id' => 'required',
            'amount' => 'required|numeric|min:0',
            'description' => 'required|string',
            'deducton_type' => 'required|string',
            'date_time' => 'required|date',
            'value_type' => 'nullable|string|in:fixed,percentage',
        ]);

        try {
            $loan = CustomerLoan::findOrFail($request->customer_loan_id);
            $amount = $request->amount;

            // If percentage, calculate absolute amount based on loan amount
            if ($request->value_type === 'percentage') {
                $amount = $loan->loan_amount * ($request->amount / 100);
            }

            LoanOtherCharges::create([
                'customer_loan_id' => $loan->id,
                'type' => 'additionaly_added',
                'description' => $request->description,
                'deducton_type' => $request->deducton_type,
                'amount' => $amount,
                'date_time' => $request->date_time,
                'created_by' => Auth::id(),
            ]);

            // Update loan balances
            $loan->other_charges_total += $amount;
            $loan->total_loan_amount += $amount;
            $loan->total_balance += $amount;
            $loan->save();

            return response()->json([
                'success' => true,
                'message' => 'Additional charge added successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add charge: ' . $e->getMessage(),
            ], 500);
        }
    }
}
