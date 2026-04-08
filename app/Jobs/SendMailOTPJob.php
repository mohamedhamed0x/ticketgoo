<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use App\Services\GraphMailService;
use Illuminate\Support\Facades\Log;

class SendMailOTPJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $email;
    public $name;
    public $otp;

    /**
     * Create a new job instance.
     */
    public function __construct(string $email, string $name, string $otp)
    {
        $this->email = $email;
        $this->name = $name;
        $this->otp = $otp;
    }

    /**
     * Execute the job.
     */
    public function handle(GraphMailService $mailService): void
    {
        try {
            $mailService->sendMail(
                $this->email,
                'Verification Code',
                view('emails.otp', ['otp' => $this->otp, 'name' => $this->name])->render()
            );
        } catch (\Throwable $e) {
            Log::error('OTP email failed via Job', [
                'email' => $this->email,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
