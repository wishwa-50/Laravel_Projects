<?php

namespace App\Traits;

use App\Jobs\SendSmsJob;
use App\Models\SmsLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

trait SendSmsTrait
{
    function sendSms($number, $message)
    {
        try {
            // $number = '0771992125';
            // $message = 'Test SMS.......';
            if (app()->environment(['local', 'staging', 'production']) && env('SMS_ENABLED') == true) {
                $url =  env('SMS_API_URL');

                $params = [
                    'user_id'   => env('SMS_USER_ID'),
                    'api_key'   => env('SMS_API_KEY'),
                    'sender_id' => env('SMS_SENDER_ID'),
                    'to'        => $number,
                    'message'   => $message,
                ];

                // Send request with query parameters
                $response = Http::withoutVerifying()->get($url, $params);

                // Check if the response is successful
                if ($response->successful()) {
                    $data = $response->body();
                    $data = json_decode($data, true);
                } else {
                    $data = [
                        'error'  => 'SMS sending failed',
                        'status' => $response->status(),
                        'body'   =>  json_decode($response->body(), true),
                    ];
                }
                $this->createLoger($number, $message, $data);
            }
        } catch (\Throwable $th) {
            $this->createLoger($number, $message, $th);
        }
    }

    public function createLoger($number, $message, $data)
    {
        try {
            $sms_log = SmsLog::create([
                'number' => $number,
                'sms_body' => $message,
                'response' => json_encode($data),
            ]);
            return  $sms_log;
        } catch (\Throwable $th) {
            $sms_log = SmsLog::create([
                'number' => $number,
                'sms_body' => $message,
                'response' => $th->getMessage(),
            ]);
            return  $sms_log;
        }
    }

    public function sendSmsJob($number, $message)
    {
        SendSmsJob::dispatch($number, $message)->onQueue('sms');
    }
}
