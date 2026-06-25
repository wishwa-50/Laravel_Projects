<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CustomerSavingAccount;
use App\Services\SavingAccountService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SavingTransactionController extends Controller
{
    public function store(Request $request, SavingAccountService $service)
    {
        // ✅ If you want it from header (recommended for API):
        // $branchId = (int) $request->header('X-Branch-Id', 0);

        // ✅ If this API is called inside your system with session:
        $branchId = (int) (session('branch_id') ?? 0);

        // You can also accept branch_id in body if needed:
        if ($branchId <= 0 && $request->filled('branch_id')) {
            $branchId = (int) $request->branch_id;
        }

        $userId = (int) (session('user_id') ?? 0);

        $v = Validator::make($request->all(), [
            'acc_center_cus_id'  => 'required|integer',
            'action'       => 'required|in:deposit,withdraw',
            'amount'       => 'required|numeric|min:0.01',
            'description'  => 'nullable|string|max:255',

            // optional if you support cash/bank
            'cash_or_bank'    => 'nullable|in:cash,bank',
            'bank_account_id' => 'nullable|integer',
        ]);

        $v->sometimes('bank_account_id', 'required|integer|min:1', function ($input) {
            return (($input->cash_or_bank ?? 'cash') === 'bank');
        });

        if ($v->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $v->errors()->first(),
                'errors'  => $v->errors(),
            ], 422);
        }

        if ($branchId <= 0) {
            return response()->json([
                'status' => false,
                'message' => 'Branch id not found (session/header/body).'
            ], 422);
        }

        $customer = \App\Models\Customer::query()
            ->select('id', 'acc_center_cus_id')
            ->where('acc_center_cus_id', (int)$request->acc_center_cus_id)
            ->first();

        if (!$customer) {
            return response()->json([
                'status'  => false,
                'message' => 'Customer not found for given acc_center_cus_id.'
            ], 404);
        }

        $localCustomerId = (int)$customer->id;

        // ✅ Find customer's active saving account
        $account = CustomerSavingAccount::query()
            ->where('customer_id', $localCustomerId)
            ->where('branch_id', $branchId)
            ->where('account_status', 'active')
            ->orderByDesc('id')
            ->first();

        if (!$account) {
            return response()->json([
                'status'  => false,
                'message' => 'Active saving account not found for this customer.'
            ], 404);
        }

        try {
            $result = $service->transact(
                branchId: $branchId,
                accountId: (int)$account->id,
                amount: (float)$request->amount,
                action: (string)$request->action,
                description: $request->description,
                typeId: null,
                userId: $userId,
                dateTime: null,
                cashOrBank: (string)($request->cash_or_bank ?? 'cash'),
                bankAccountId: $request->bank_account_id ? (int)$request->bank_account_id : 0,
                postDoubleEntries: false // ✅ IMPORTANT (skip Account Center API)
            );

            return response()->json([
                'status'  => true,
                'message' => 'Saving transaction saved.',
                'account' => [
                    'id'         => $result['account']->id,
                    'account_no' => $result['account']->account_no,
                    'customer_id'=> $result['account']->customer_id,
                    'balance'    => (float)$result['account']->balance,
                    'status'     => $result['account']->account_status,
                ],
                'log' => [
                    'id'          => $result['log']->id,
                    'date_time'   => $result['log']->date_time,
                    'type'        => $result['log']->type,
                    'type_id'     => $result['log']->type_id,
                    'description' => $result['log']->description,
                    'credit'      => (float)$result['log']->credit,
                    'debit'       => (float)$result['log']->debit,
                    'balance'     => (float)$result['log']->balance,
                ],
            ]);

        } catch (ValidationException $e) {

            return response()->json([
                'status'  => false,
                'message' => $e->errors()['amount'][0] ?? $e->errors()['action'][0] ?? 'Validation error.',
                'errors'  => $e->errors(),
            ], 422);

        } catch (\Throwable $e) {

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage() ?: 'Server error.',
            ], 500);
        }
    }
}