<?php

namespace App\Jobs;

use App\Services\SmsMisrService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendSMSOTPJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $mobile;
    public string $otp;

    /**
     * Create a new job instance.
     */
    public function __construct(string $mobile, string $otp)
    {
        $this->mobile = $mobile;
        $this->otp = $otp;
    }

    /**
     * Execute the job.
     */
    public function handle(SmsMisrService $smsService): void
    {
        try {
            $smsService->sendOtp($this->mobile, $this->otp);
        } catch (\Throwable $e) {
            Log::error('OTP SMS failed via Job', [
                'mobile' => substr($this->mobile, 0, 3) . '****' . substr($this->mobile, -3),
                'error' => $e->getMessage(),
            ]);
        }
    }
}
