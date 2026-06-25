<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsTemplateService
{
    public function getTemplate(int $branchId, string $subSystem, string $templateName): ?array
    {
        $baseUrl = rtrim(env('ACCOUNT_CENTER_BACKEND_URL'), '/');
        $url     = $baseUrl . "/api/subsystem/{$branchId}/sms-templates";

        try {
            $token = session('auth_token');

            $req = Http::timeout(15)->acceptJson();
            if (!empty($token)) $req = $req->withToken($token);

            $res = $req->get($url, [
                'subSystem'    => $subSystem,
                'templateName' => $templateName,
            ]);

            if (!$res->successful()) {
                Log::warning('SMS template fetch failed', [
                    'url'          => $url,
                    'status'       => $res->status(),
                    'body'         => mb_substr($res->body(), 0, 1500),
                    'branchId'     => $branchId,
                    'subSystem'    => $subSystem,
                    'templateName' => $templateName,
                ]);
                return null;
            }

            return $res->json();

        } catch (\Throwable $e) {
            Log::error('SMS template fetch exception', [
                'branchId'     => $branchId,
                'subSystem'    => $subSystem,
                'templateName' => $templateName,
                'error'        => $e->getMessage(),
            ]);
            return null;
        }
    }

    public function extractTemplateText(?array $tpl): ?string
    {
        if (empty($tpl) || !is_array($tpl)) return null;

        if (isset($tpl['template']) && is_string($tpl['template'])) return $tpl['template'];
        if (isset($tpl['body']) && is_string($tpl['body'])) return $tpl['body'];
        if (isset($tpl['content']) && is_string($tpl['content'])) return $tpl['content'];

        // Your format: { success:true, template:[ { Template:"..." } ] }
        if (isset($tpl['template']) && is_array($tpl['template']) && !empty($tpl['template'][0])) {
            $row = $tpl['template'][0];
            if (is_array($row)) {
                if (isset($row['Template']) && is_string($row['Template'])) return $row['Template'];
                if (isset($row['template']) && is_string($row['template'])) return $row['template'];
                if (isset($row['body']) && is_string($row['body'])) return $row['body'];
                if (isset($row['content']) && is_string($row['content'])) return $row['content'];
            }
        }

        if (isset($tpl['data']) && is_array($tpl['data'])) {
            return $this->extractTemplateText($tpl['data']);
        }

        return null;
    }

    public function render(string $templateText, array $vars): string
    {
        $out = $templateText;

        foreach ($vars as $k => $v) {
            $val = (string)($v ?? '');

            $patterns = [
                '/@' . preg_quote($k, '/') . '@/u',
                '/\{\{\s*' . preg_quote($k, '/') . '\s*\}\}/u',
                '/\{\s*'   . preg_quote($k, '/') . '\s*\}/u',
                '/\[\s*'   . preg_quote($k, '/') . '\s*\]/u',
            ];

            $out = preg_replace($patterns, $val, $out);
        }

        return trim($out);
    }

    /**
     * ✅ POST /api/subsystem/{branchId}/send-sms
     * Backend expects:
     * { customerId, smsText, smsType, templateName, asipiyaSoftware }
     */
    public function sendSms(
        int $branchId,
        int $customerId,
        string $templateName,
        string $smsText,
        string $smsType,
        string $asipiyaSoftware = 'microfinance',
        array $meta = []
    ): bool {
        $baseUrl = rtrim(env('ACCOUNT_CENTER_BACKEND_URL'), '/');
        $url     = $baseUrl . "/api/subsystem/{$branchId}/send-sms";

        try {
            $token = session('auth_token');

            $req = Http::timeout(15)->acceptJson();
            if (!empty($token)) $req = $req->withToken($token);

            $payload = [
                'customerId'      => $customerId,
                'templateName'    => $templateName,     // ✅ REQUIRED now
                'smsText'         => $smsText,
                'smsType'         => $smsType,
                'asipiyaSoftware' => $asipiyaSoftware,  // ✅ Fixes validation error
                'meta'            => $meta,
            ];

            $res = $req->post($url, $payload);

            if (!$res->successful()) {
                Log::warning('SMS send failed', [
                    'url'        => $url,
                    'status'     => $res->status(),
                    'body'       => mb_substr($res->body(), 0, 1500),
                    'branchId'   => $branchId,
                    'customerId' => $customerId,
                    'smsType'    => $smsType,
                    'payload'    => $payload,
                ]);
                return false;
            }

            return true;

        } catch (\Throwable $e) {
            Log::error('SMS send exception', [
                'branchId'   => $branchId,
                'customerId' => $customerId,
                'smsType'    => $smsType,
                'error'      => $e->getMessage(),
            ]);
            return false;
        }
    }
}