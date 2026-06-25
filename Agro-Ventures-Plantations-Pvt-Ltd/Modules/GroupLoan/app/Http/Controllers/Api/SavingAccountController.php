<?php

namespace Modules\GroupLoan\app\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\SendSmsTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Modules\Admin\app\Models\CashRegister;
use Modules\GroupLoan\app\Models\SavingAccount;
use Modules\GroupLoan\app\Models\SavingAccountTransaction;
use Illuminate\Support\Facades\DB;

class SavingAccountController extends Controller
{
    use SendSmsTrait;
    public function index(Request $request) {}

    public function getSavingAccountsByCustomer(Request $request, $customer_id)
    {
        try {
            // Validate input
            $validator = Validator::make(['customer_id' => $customer_id], [
                'customer_id' => 'required|exists:saving_accounts,customer_id',
            ]);

            if ($validator->fails()) {
                return $this->sendResponse(false, 'Validation Error', $validator->errors(), 422);
            }

            // Fetch saving accounts
            $savingAccounts = SavingAccount::where('customer_id', $customer_id)
                ->where('status', 'active')
                ->get()
                ->map(function ($account) {
                    return [
                        'id'             => $account->id,
                        'account_number' => $account->account_number,
                        'customer_id'    => $account->customer_id,
                        'account_type'   => $account->account_type,
                        'opening_date'   => $account->opening_date,
                        'status'         => $account->status,
                    ];
                });

            return $this->sendResponse(true, 'Saving Accounts', $savingAccounts);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getSavingAccountData(Request $request, $account_id)
    {
        try {
            // Validate input
            $validator = Validator::make(['account_id' => $account_id], [
                'account_id' => 'required|exists:saving_accounts,id',
            ]);
            if ($validator->fails()) {
                return $this->sendResponse(false, 'Validation Error', $validator->errors(), 422);
            }
            // Fetch saving account data
            $savingAccount = SavingAccount::with('customer')
                ->where('status', 'active')
                ->find($account_id);

            if (!$savingAccount) {
                return $this->sendResponse(false, ['message' => 'Account not found'], [], 404);
            }
            $data = [
                'id'                => $savingAccount->id,
                'account_number'    => $savingAccount->account_number,
                'account_type'      => $savingAccount->account_type,
                'initial_deposit_amount' => $savingAccount->initial_deposit_amount,
                'minimum_balance'   => $savingAccount->minimum_balance,
                'current_balance'   => $savingAccount->current_balance,
                'status'            => $savingAccount->status,
                'customer'          => $savingAccount->customer ? [
                    'id'        => $savingAccount->customer->id,
                    'code'      => $savingAccount->customer->code,
                    'name'      => $savingAccount->customer->full_name,
                    'gender'    => $savingAccount->customer->gender,
                    'dob'       => $savingAccount->customer->dob,
                    'mobile_no' => $savingAccount->customer->mobile_no,
                    'nic'       => $savingAccount->customer->nic,
                    'address'   => $savingAccount->customer->address,
                ] : null, // Handle if customer is null
            ];
            return $this->sendResponse(true, 'Saving Account Data', $data);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }


    public function storeSavingDeposit(Request $request)
    {
        try {
            DB::beginTransaction();
            // Validate input
            $validator = Validator::make($request->all(), [
                'account_id' => 'required|exists:saving_accounts,id',
                'type' => 'required|string|in:CR',
                'deposit_amount' => 'required|numeric',
                'description' => 'nullable|string',
                'current_balance' => 'required|numeric',
            ]);
            if ($validator->fails()) {
                return $this->sendResponse(false, 'Validation Error', $validator->errors(), 422);
            }
            $cash_register = CashRegister::where('user_id', auth()->id())
            ->where('status', '1')
            ->whereDate('date', \Carbon\Carbon::today())
            ->latest('id')
            ->first();
            if (!$cash_register) {
                return $this->sendResponse(false, 'Cash Register Not Found', [], 404);
            }
            // store saving account data
            $latest_balance = SavingAccount::find($request->account_id);
            $current_balance = $latest_balance ? $latest_balance->current_balance : 0;

            $data = SavingAccountTransaction::create([
                'account_id' => $request->account_id,
                'date' => now(),
                'type' => 'CR',
                'credit' => $request->deposit_amount,
                'description' => 'Deposit',
                'amount' => $request->deposit_amount,
                'balance' => ($current_balance + $request->deposit_amount),
                'created_by' => auth()->user()->id,
                'ref_no' => null,
                'cash_register_id' => $cash_register ? $cash_register->id : null,
                'source' => 'app'
            ]);

            if ($data) {
                $this->sendSavingAccountDepositNotification($data);
                DB::commit();
                return $this->sendResponse(true, 'Saving Account Data Stored Successfully', $data);
            } else {
                DB::rollBack();
                return $this->sendResponse(false, 'Saving Account Data Stored Failed', [], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function storeSavingWithdrawal(Request $request)
    {
        try {
            DB::beginTransaction();
            // Validate input
            $validator = Validator::make($request->all(), [
                'account_id' => 'required|exists:saving_accounts,id',
                'type' => 'required|string|in:DR',
                'withdraw_amount' => 'required|numeric',
                'description' => 'nullable|string',
                'current_balance' => 'required|numeric',
            ]);
            if ($validator->fails()) {
                return $this->sendResponse(false, 'Validation Error', $validator->errors(), 422);
            }
            $cash_register = CashRegister::where('user_id', auth()->id())
            ->where('status', '1')
            ->whereDate('date', \Carbon\Carbon::today())
            ->latest('id')
            ->first();
            if (!$cash_register) {
                return $this->sendResponse(false, 'Cash Register Not Found', [], 404);
            }
            $latest_balance = SavingAccount::find($request->account_id);
            $balance = $latest_balance->current_balance - $latest_balance->minimum_balance;
            if ($balance < $request->withdraw_amount) {
                return $this->sendResponse(false, "Your account's minimum balance cannot be exceeded. !", [], 422);
            }
            $current_balance = $latest_balance ? $latest_balance->current_balance : 0;
            $current_balance = $latest_balance ? $latest_balance->current_balance : 0;
            $description = $request->description ?? 'Withdrawal';
            $data = SavingAccountTransaction::create([
                'account_id' => $request->account_id,
                'date' => now(),
                'type' => 'DR',
                'debit' => $request->withdraw_amount,
                'description' => $description,
                'amount' =>  $request->withdraw_amount,
                'balance' => ($current_balance - $request->withdraw_amount),
                'created_by' => auth()->user()->id,
                'ref_no' => null,
                'cash_register_id' => $cash_register ? $cash_register->id : null,
                'source' => 'app'
            ]);
            if ($data) {
                $this->sendSavingAccountWithdrawalNotification($data);
                DB::commit();
                return $this->sendResponse(true, 'Saving Account Data Stored Successfully', $data);
            } else {
                DB::rollBack();
                return $this->sendResponse(false, 'Saving Account Data Stored Failed', [], 500);
            }
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function sendSavingAccountDepositNotification($data)
    {
        try {
            $number = $data->account->customer?->mobile_no ?? "";
            if ($number) {
                $message = "Dear " . $data->account->customer->title->title . "." . $data->account->customer->name_with_initial . "," . number_format($data->amount, 2) . " Credited to your Member A/C on " . date('d-m-Y') . ". AvlBal " . number_format($data->balance, 2) . ". Contact us at ******* if you have any question.";
                $this->sendSms($number, $message);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function sendSavingAccountWithdrawalNotification($data)
    {
        try {
            $number = $data->account->customer?->mobile_no ?? "";
            if ($number) {
                $message = "Dear " . $data->account->customer->title->title . "." . $data->account->customer->name_with_initial . "," . number_format($data->amount, 2) . " Debited from your Member A/C on " . date('d-m-Y') . ". AvlBal " . number_format($data->balance, 2) . ". Contact us at ******* if you have any question.";
                $this->sendSms($number, $message);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    public function getSavingAccoutTransaction(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'account_id' => 'required|exists:saving_accounts,id',
                'from' => 'nullable|date|before_or_equal:to',
                'to' => 'nullable|date|after_or_equal:from',
            ]);


            if ($validator->fails()) {
                return $this->sendResponse(false, 'Validation Error', $validator->errors(), 422);
            }
            // Fetch saving account transactions

            $startDate = $request->from ? Carbon::parse($request->from)->startOfDay()->format('Y-m-d') : null;
            $endDate = $request->to ? Carbon::parse($request->to)->endOfDay()->format('Y-m-d') : null;

            $data = SavingAccountTransaction::where('account_id', $request->account_id)
                ->when($startDate && $endDate, function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('date', [$startDate, $endDate]);
                })
                ->latest('id')
                ->get();


            return $this->sendResponse(true, 'Saving Account Transactions', $data);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }
}
