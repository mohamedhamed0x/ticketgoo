<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class OtpService
{
    public function issue(User $user, int $ttlMinutes = 10): string
    {
        $otp = app()->environment('production')
            ? str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT)
            : '123456';

        $user->forceFill([
            'code' => Hash::make($otp),
            'otp_expires_at' => now()->addMinutes($ttlMinutes),
            'otp_sent_at' => now(),
        ])->save();

        return $otp;
    }

    public function verify(User $user, string $otp): bool
    {
        if (empty($user->code)) {
            return false;
        }

        if ($user->otp_expires_at && now()->greaterThan($user->otp_expires_at)) {
            return false;
        }

        // Backward compatibility: support old plain-text OTP values.
        return Hash::check($otp, $user->code) || hash_equals((string) $user->code, $otp);
    }

    public function clear(User $user): void
    {
        $user->forceFill([
            'code' => null,
            'otp_expires_at' => null,
            'otp_sent_at' => null,
        ])->save();
    }
}
