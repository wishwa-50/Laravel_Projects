<?php

namespace App\Services;

use App\Models\CustomerSavingAccount;
use App\Models\SavingAccountLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class SavingAccountService
{
    public function transact(
        int $branchId,               // ✅ IMPORTANT (same as loan payment API)
        int $accountId,
        float $amount,
        string $action,              // deposit | withdraw
        ?string $description = null,
        ?int $typeId = null,
        ?int $userId = null,
        ?string $dateTime = null,
        ?string $cashOrBank = 'cash',
        ?int $bankAccountId = null,
        bool $postDoubleEntries = true   // ✅ NEW
    ): array {

        $amount = (float)$amount;

        if ($amount <= 0) {
            throw ValidationException::withMessages([
                'amount' => 'Amount must be greater than 0.'
            ]);
        }

        if (!in_array($action, ['deposit','withdraw'], true)) {
            throw ValidationException::withMessages([
                'action' => 'Invalid action.'
            ]);
        }

        if (!in_array($cashOrBank, ['cash','bank'], true)) {
            throw ValidationException::withMessages([
                'cashOrBank' => 'Invalid cashOrBank value.'
            ]);
        }

        if ($cashOrBank === 'bank' && empty($bankAccountId)) {
            throw ValidationException::withMessages([
                'bankAccountId' => 'Bank account required.'
            ]);
        }

        $now = $dateTime ?: now()->format('Y-m-d H:i:s');

        return DB::transaction(function () use (
            $branchId,
            $accountId,
            $amount,
            $action,
            $description,
            $typeId,
            $userId,
            $now,
            $cashOrBank,
            $bankAccountId,
            $postDoubleEntries
        ) {

            $account = CustomerSavingAccount::query()
                ->where('id',$accountId)
                ->lockForUpdate()
                ->first();

            if (!$account) {
                throw ValidationException::withMessages([
                    'account_id' => 'Saving account not found.'
                ]);
            }

            $current = (float)($account->balance ?? 0);

            $credit = 0;
            $debit  = 0;

            if ($action === 'deposit') {

                $credit = $amount;
                $newBal = $current + $amount;
                $type   = 'deposit';

            } else {

                if ($current < $amount) {
                    throw ValidationException::withMessages([
                        'amount' => 'Insufficient balance.'
                    ]);
                }

                $debit  = $amount;
                $newBal = $current - $amount;
                $type   = 'withdraw';
            }

            $desc = $description ?: ucfirst($type);

            // ============================================================
            // ✅ POST DOUBLE ENTRY TO ACCOUNT CENTER (FIRST)
            // ============================================================
            if ($postDoubleEntries) {
                if ($type === 'deposit') {

                    $this->postSavingDepositDoubleEntries(
                        branchId: $branchId,
                        amount: $amount,
                        description: $desc,
                        cashOrBank: $cashOrBank,
                        bankAccountId: $bankAccountId
                    );

                } else {

                    $this->postSavingWithdrawalDoubleEntries(
                        branchId: $branchId,
                        amount: $amount,
                        description: $desc,
                        cashOrBank: $cashOrBank,
                        bankAccountId: $bankAccountId
                    );
                }
            }


            // ============================================================
            // ✅ UPDATE BALANCE AFTER SUCCESS
            // ============================================================

            $account->balance = $newBal;
            $account->save();

            $log = SavingAccountLog::create([
                'customer_saving_account_id' => $account->id,
                'date_time'   => $now,
                'type'        => $type,
                'type_id'     => $typeId ? (string)$typeId : null,
                'description' => $desc,
                'credit'      => round($credit,2),
                'debit'       => round($debit,2),
                'balance'     => round($newBal,2),
                'created_by'  => $userId ?: null,
            ]);

            return [
                'account' => $account->fresh(),
                'log'     => $log,
            ];
        });
    }

    // ============================================================
    // ✅ DEPOSIT DOUBLE ENTRY
    // ============================================================

    private function postSavingDepositDoubleEntries(
        int $branchId,
        float $amount,
        string $description,
        string $cashOrBank,
        ?int $bankAccountId
    ): array {

        $baseUrl = rtrim((string) env('ACCOUNT_CENTER_BACKEND_URL'), '/');

        if (!$baseUrl) {
            throw new \Exception("ACCOUNT_CENTER_BACKEND_URL is not configured.");
        }

        $payload = [
            "type"          => "Saving Deposit",
            "description"   => $description,
            "cashOrBank"    => $cashOrBank,
            "bankAccountId" => $cashOrBank === 'bank' ? (int)($bankAccountId ?? 0) : 0,
            "amount"        => round($amount,2),
        ];

        \Log::info("SavingDeposit DoubleEntry payload", $payload);

        $token = session('auth_token');
        $req   = \Http::timeout(12)->acceptJson()->asJson();
        if ($token) $req = $req->withToken($token);

        // ⭐⭐⭐⭐⭐ IMPORTANT URL ⭐⭐⭐⭐⭐
        $res = $req->post(
            $baseUrl . "/api/double-entries/{$branchId}/saving-deposit-double-entries",
            $payload
        );



        if (!$res->successful()) {

            \Log::error("SavingDeposit DoubleEntry failed",[
                "status"=>$res->status(),
                "body"=>$res->body()
            ]);

            $msg = $res->json('message')
                ?? (str_contains($res->header('content-type',''),'text/html')
                    ? 'Account Center route not found (Cannot POST). Check backend URL.'
                    : $res->body());

            throw new \Exception("Saving deposit double-entry API failed: ".$msg);
        }

        return (array)$res->json();
    }

    // ============================================================
    // ✅ WITHDRAWAL DOUBLE ENTRY
    // ============================================================

    private function postSavingWithdrawalDoubleEntries(
        int $branchId,
        float $amount,
        string $description,
        string $cashOrBank,
        ?int $bankAccountId
    ): array {

        $baseUrl = rtrim((string) env('ACCOUNT_CENTER_BACKEND_URL'), '/');

        if (!$baseUrl) {
            throw new \Exception("ACCOUNT_CENTER_BACKEND_URL is not configured.");
        }

        $payload = [
            "type"          => "Saving Withdrawal",
            "description"   => $description,
            "cashOrBank"    => $cashOrBank,
            "bankAccountId" => $cashOrBank === 'bank' ? (int)($bankAccountId ?? 0) : 0,
            "amount"        => round($amount,2),
        ];

        \Log::info("SavingWithdrawal DoubleEntry payload", $payload);

        $token = session('auth_token');
        $req   = \Http::timeout(12)->acceptJson()->asJson();
        if ($token) $req = $req->withToken($token);

        $res = $req->post(
            $baseUrl . "/api/double-entries/{$branchId}/saving-withdrawal-double-entries",
            $payload
        );

        if (!$res->successful()) {

            \Log::error("SavingWithdrawal DoubleEntry failed",[
                "status"=>$res->status(),
                "body"=>$res->body()
            ]);

            $msg = $res->json('message')
                ?? (str_contains($res->header('content-type',''),'text/html')
                    ? 'Account Center route not found (Cannot POST).'
                    : $res->body());

            throw new \Exception("Saving withdrawal double-entry API failed: ".$msg);
        }

        return (array)$res->json();
    }
}