<?php

use App\Http\Controllers\CustomerLogController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

function postLoanPaymentDoubleEntries(
    int $branchId,
    int $loanId,
    int $customerId,
    float $amount,
    float $penalty,
    float $interest,
    float $capital,
    float $saving,
    float $additional,
    ?int $bankAccountId,
    string $description,
): array {

    $baseUrl = rtrim(env('ACCOUNT_CENTER_BACKEND_URL'), '/');
    $token   = session('auth_token');
    $payload = [
        "microfinanceLoanId"     => (int)$loanId,
        "amount"                 => (float) round($amount, 2),
        "customerId"             => (int)$customerId,
        "type"                   => "Loan Payment",
        "paymentType"            => "payment",
        "description"            => (string)$description,
        "penaltyAmount"          => (float) round($penalty, 2),
        "interestAmount"         => (float) round($interest, 2),
        "loanCapitalAmount"      => (float) round($capital, 2),
        "customerSavingAmount"   => (float) round($saving, 2),
        "additionalChargeAmount" => (float) round($additional, 2),
        "bankAccountId"          => $bankAccountId ? (int)$bankAccountId : 0, // IMPORTANT
    ];

    \Log::info("DoubleEntry payload", $payload);


    $req = \Http::timeout(12)->acceptJson()->asJson();
    if ($token) $req = $req->withToken($token);

    $res = $req->post(
        $baseUrl . "/api/double-entries/{$branchId}/microfinance-loan-payment-double-entries",
        $payload
    );

    if (!$res->successful()) {
        \Log::error("DoubleEntry failed", [
            "status" => $res->status(),
            "body"   => $res->body(),
            "json"   => $res->json(),
        ]);
        $msg = $res->json('message') ?? $res->body();
        throw new \Exception("Double-entry API failed: " . $msg);
    }

    return $res->json();
}

function postLoanPaymentUndoDoubleEntries(
    int $branchId,
    int $loanId,
    int $customerId,
    float $amount,
    float $penalty,
    float $interest,
    float $capital,
    float $saving,
    float $additional,
    ?int $bankAccountId,
    string $description,
): array {

    $baseUrl = rtrim(env('ACCOUNT_CENTER_BACKEND_URL'), '/');
    $token   = session('auth_token');

    $payload = [
        "microfinanceLoanId"     => (int)$loanId,
        "amount"                 => (float) round($amount, 2),          // should be negative
        "customerId"             => (int)$customerId,
        "type"                   => "Payment Undo",
        "paymentType"            => "payment-undo",                     // ✅ important
        "description"            => (string)$description,

        "penaltyAmount"          => (float) round($penalty, 2),         // negative
        "interestAmount"         => (float) round($interest, 2),        // negative
        "loanCapitalAmount"      => (float) round($capital, 2),         // negative
        "customerSavingAmount"   => (float) round($saving, 2),          // negative
        "additionalChargeAmount" => (float) round($additional, 2),      // negative
        "bankAccountId"          => $bankAccountId ? (int)$bankAccountId : 0,
    ];

    \Log::info("DoubleEntry UNDO payload", $payload);

    $req = \Http::timeout(12)->acceptJson()->asJson();
    if ($token) $req = $req->withToken($token);

    $res = $req->post(
        $baseUrl . "/api/double-entries/{$branchId}/microfinance-loan-payment-double-entries",
        $payload
    );

    if (!$res->successful()) {
        \Log::error("DoubleEntry UNDO failed", [
            "status" => $res->status(),
            "body"   => $res->body(),
            "json"   => $res->json(),
        ]);
        $msg = $res->json('message') ?? $res->body();
        throw new \Exception("Double-entry API failed: " . $msg);
    }

    return $res->json();
}


function postSavingDepositDoubleEntries(
    float $amount,
    string $description,
    string $cashOrBank,     // cash | bank
    ?int $bankAccountId
): array {
    $baseUrl = rtrim((string) env('ACCOUNT_CENTER_BACKEND_URL'), '/');
    if (!$baseUrl) {
        throw new \Exception("ACCOUNT_CENTER_BACKEND_URL is not configured.");
    }

    if (!in_array($cashOrBank, ['cash', 'bank'], true)) {
        throw ValidationException::withMessages([
            'cashOrBank' => "Invalid cashOrBank. Use 'cash' or 'bank'."
        ]);
    }

    $payload = [
        'type'         => 'Saving Deposit',
        'description'  => (string) $description,
        'cashOrBank'   => $cashOrBank,
        'bankAccountId'=> $cashOrBank === 'bank' ? (int)($bankAccountId ?? 0) : 0, // IMPORTANT (same as your loan)
        'amount'       => (float) round($amount, 2),
    ];

    \Log::info("Saving Deposit DoubleEntry payload", $payload);

    $token = session('auth_token');
    $req = \Http::timeout(12)->acceptJson()->asJson();
    if ($token) $req = $req->withToken($token);

    $res = $req->post($baseUrl . "/api/subsystem/saving-deposit-double-entries", $payload);

    if (!$res->successful()) {
        \Log::error("Saving Deposit DoubleEntry failed", [
            "status" => $res->status(),
            "body"   => $res->body(),
            "json"   => $res->json(),
        ]);
        $msg = $res->json('message') ?? $res->body();
        throw new \Exception("Saving deposit double-entry API failed: " . $msg);
    }

    return $res->json();
}

function postSavingWithdrawalDoubleEntries(
    float $amount,
    string $description,
    string $cashOrBank,     // cash | bank
    ?int $bankAccountId
): array {
    $baseUrl = rtrim((string) env('ACCOUNT_CENTER_BACKEND_URL'), '/');
    if (!$baseUrl) {
        throw new \Exception("ACCOUNT_CENTER_BACKEND_URL is not configured.");
    }

    if (!in_array($cashOrBank, ['cash', 'bank'], true)) {
        throw ValidationException::withMessages([
            'cashOrBank' => "Invalid cashOrBank. Use 'cash' or 'bank'."
        ]);
    }

    $payload = [
        'type'         => 'Saving Withdrawal',
        'description'  => (string) $description,
        'cashOrBank'   => $cashOrBank,
        'bankAccountId'=> $cashOrBank === 'bank' ? (int)($bankAccountId ?? 0) : 0,
        'amount'       => (float) round($amount, 2),
    ];

    \Log::info("Saving Withdrawal DoubleEntry payload", $payload);

    $token = session('auth_token');
    $req = \Http::timeout(12)->acceptJson()->asJson();
    if ($token) $req = $req->withToken($token);

    $res = $req->post($baseUrl . "/api/subsystem/saving-withdrawal-double-entries", $payload);

    if (!$res->successful()) {
        \Log::error("Saving Withdrawal DoubleEntry failed", [
            "status" => $res->status(),
            "body"   => $res->body(),
            "json"   => $res->json(),
        ]);
        $msg = $res->json('message') ?? $res->body();
        throw new \Exception("Saving withdrawal double-entry API failed: " . $msg);
    }

    return $res->json();
}


if (!function_exists('sendTemplateSms')) {

    function sendTemplateSms(
        int $branchId,
        int $customerId,          // ✅ Account Center customer ID (customers.acc_center_cus_id)
        string $templateName,     // ✅ MUST be sent to API too
        string $smsType,
        array $vars,
        array $meta = [],
        string $asipiyaSoftware = 'microfinance'
    ): void {
        try {
            /** @var \App\Services\SmsTemplateService $sms */
            $sms = app(\App\Services\SmsTemplateService::class);

            // 1) Fetch template from Account Center
            $tpl = $sms->getTemplate($branchId, $asipiyaSoftware, $templateName);

            // 2) Extract template string
            $templateText = $sms->extractTemplateText($tpl);

            if (!is_string($templateText) || trim($templateText) === '') {
                Log::warning('SMS template text not found or not string', [
                    'branchId'      => $branchId,
                    'templateName'  => $templateName,
                    'raw_type'      => gettype($templateText),
                    'raw'           => $templateText,
                    'tpl'           => $tpl,
                ]);
                return;
            }

            // 3) Replace placeholders
            $smsText = $sms->render($templateText, $vars);

            if (trim($smsText) === '') return;

            // 4) Send SMS (API requires templateName also)
            $ok = $sms->sendSms(
                branchId: $branchId,
                customerId: $customerId,
                templateName: $templateName,           // ✅ added
                smsText: $smsText,
                smsType: $smsType,
                asipiyaSoftware: $asipiyaSoftware,     // ✅ added (validation error fix)
                meta: $meta
            );

            if (!$ok) {
                Log::warning('SMS send returned false', [
                    'branchId'     => $branchId,
                    'customerId'   => $customerId,
                    'smsType'      => $smsType,
                    'templateName' => $templateName,
                ]);
            }

        } catch (\Throwable $e) {
            Log::error('sendTemplateSms failed', [
                'templateName' => $templateName,
                'error'        => $e->getMessage(),
            ]);
        }
    }
}