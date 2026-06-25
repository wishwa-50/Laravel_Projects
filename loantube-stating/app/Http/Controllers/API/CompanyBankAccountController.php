<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\API\CompanyBankAccount;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CompanyBankAccountController extends Controller
{
    /**
     * Get the bank account row for the currently authenticated user
     */
    public function getMyBankAccount(Request $request): JsonResponse
    {
        // Get the logged in user's ID
        $userId = $request->user()->id;

        // Find the first row where 'User' column matches the logged-in user's ID
        $bankAccount = CompanyBankAccount::where('User', $userId)->first();

        if (!$bankAccount) {
            return response()->json([
                'success' => false,
                'message' => 'Bank account not found for the current user',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $bankAccount,
        ]);
    }
}
