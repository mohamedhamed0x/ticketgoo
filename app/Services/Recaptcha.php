<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Recaptcha
{
    public static function verify(?string $token, ?string $ip = null): bool
    {
        if (empty($token)) {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(10)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret'),
                'response' => $token,
                'remoteip' => $ip,
            ]);

            if (!$response->successful()) {
                return false;
            }

            $payload = $response->json();
            if (($payload['success'] ?? false) !== true) {
                return false;
            }

            $score = $payload['score'] ?? null;
            if ($score === null) {
                return true;
            }

            return (float) $score >= (float) config('services.recaptcha.min_score', 0.5);
        } catch (ConnectionException $e) {
            Log::error('Recaptcha request failed', ['error' => $e->getMessage()]);
            return false;
        }
    }
}
