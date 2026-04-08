<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * SMS Misr Service for sending SMS messages.
 *
 * This service integrates with the SMS Misr API for sending OTP codes
 * and other SMS notifications to Egyptian phone numbers.
 *
 * @see https://smsmisr.com/api-documentation
 */
class SmsMisrService
{
    protected string $baseUrl = 'https://smsmisr.com/api/v2/';

    /**
     * Send an OTP SMS to the given mobile number.
     *
     * @param  string  $mobile  The mobile number (Egyptian format)
     * @param  string  $otp  The OTP code to send
     * @return bool
     */
    public function sendOtp(string $mobile, string $otp): bool
    {
        if (app()->environment('testing')) {
            return true;
        }

        if (! $this->isConfigured()) {
            Log::warning('SMS Misr is not configured. OTP not sent.', [
                'mobile' => $this->maskMobile($mobile),
            ]);

            return false;
        }

        $message = $this->formatOtpMessage($otp);

        return $this->send($mobile, $message);
    }

    /**
     * Send a generic SMS message.
     *
     * @param  string  $mobile  The mobile number
     * @param  string  $message  The message content
     * @return bool
     */
    public function send(string $mobile, string $message): bool
    {
        if (app()->environment('testing')) {
            return true;
        }

        if (! $this->isConfigured()) {
            Log::warning('SMS Misr is not configured. SMS not sent.', [
                'mobile' => $this->maskMobile($mobile),
            ]);

            return false;
        }

        try {
            $response = Http::retry(3, 250)->post($this->baseUrl, [
                'environment' => config('services.smsmisr.environment', 1),
                'username' => config('services.smsmisr.username'),
                'password' => config('services.smsmisr.password'),
                'sender' => config('services.smsmisr.sender'),
                'mobile' => $this->normalizePhoneNumber($mobile),
                'language' => 2, // 1 = Arabic, 2 = English, 3 = Unicode
                'message' => $message,
            ]);

            if (! $response->successful()) {
                Log::error('SMS Misr API request failed', [
                    'mobile' => $this->maskMobile($mobile),
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);

                return false;
            }

            $data = $response->json();

            // SMS Misr returns code "1901" for success
            if (($data['code'] ?? '') !== '1901') {
                Log::error('SMS Misr returned error', [
                    'mobile' => $this->maskMobile($mobile),
                    'code' => $data['code'] ?? 'unknown',
                    'message' => $data['message'] ?? 'Unknown error',
                ]);

                return false;
            }

            Log::info('SMS sent successfully via SMS Misr', [
                'mobile' => $this->maskMobile($mobile),
            ]);

            return true;
        } catch (\Throwable $e) {
            Log::error('SMS Misr exception', [
                'mobile' => $this->maskMobile($mobile),
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Check if SMS Misr is properly configured.
     */
    public function isConfigured(): bool
    {
        return filled(config('services.smsmisr.username'))
            && filled(config('services.smsmisr.password'))
            && filled(config('services.smsmisr.sender'));
    }

    /**
     * Format the OTP message using the configured template or default.
     */
    protected function formatOtpMessage(string $otp): string
    {
        $template = config('services.smsmisr.template');

        if ($template && str_contains($template, '{otp}')) {
            return str_replace('{otp}', $otp, $template);
        }

        return "Your TicketGoo verification code is: {$otp}. Valid for 10 minutes.";
    }

    /**
     * Normalize phone number to Egyptian format.
     */
    protected function normalizePhoneNumber(string $mobile): string
    {
        // Remove any non-digit characters
        $mobile = preg_replace('/[^0-9]/', '', $mobile);

        // If starts with 0, assume Egyptian local format and add country code
        if (str_starts_with($mobile, '0')) {
            $mobile = '2' . $mobile;
        }

        // If doesn't start with 20 (Egypt), assume it's missing country code
        if (! str_starts_with($mobile, '20') && strlen($mobile) === 10) {
            $mobile = '20' . $mobile;
        }

        return $mobile;
    }

    /**
     * Mask phone number for logging (privacy).
     */
    protected function maskMobile(string $mobile): string
    {
        $length = strlen($mobile);
        if ($length <= 4) {
            return str_repeat('*', $length);
        }

        return substr($mobile, 0, 3) . str_repeat('*', $length - 6) . substr($mobile, -3);
    }
}
