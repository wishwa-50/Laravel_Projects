<?php

namespace App\Jobs;

use App\Models\SmsLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;

class SendSmsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $number;
    protected $message;

    /**
     * Create a new job instance.
     */
    public function __construct($number, $message)
    {
        $this->number = $number;
        $this->message = $message;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        try {
            if (app()->environment(['local', 'staging', 'production']) && env('SMS_ENABLED') == true) {
                $url =  env('SMS_API_URL');

                $params = [
                    'user_id'   => env('SMS_USER_ID'),
                    'api_key'   => env('SMS_API_KEY'),
                    'sender_id' => env('SMS_SENDER_ID'),
                    'to'        =>  $this->number,
                    'message'   => $this->message,
                ];

                // Send request
                $response = Http::withoutVerifying()->get($url, $params);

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

                // Log the response
                $this->createLogger($this->number, $this->message, $data);
            }
        } catch (\Throwable $th) {
            $this->createLogger($this->number, $this->message, $th);
        }
    }

    /**
     * Log SMS response.
     */
    private function createLogger($number, $message, $data)
    {
        try {
            SmsLog::create([
                'number' => $number,
                'sms_body' => $message,
                'response' => json_encode($data),
            ]);
        } catch (\Throwable $th) {
            SmsLog::create([
                'number' => $number,
                'sms_body' => $message,
                'response' => $th->getMessage(),
            ]);
        }
    }
}
