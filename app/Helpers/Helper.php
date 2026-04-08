<?php

use App\Models\Company;
use App\Services\SmsMisrService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;


if (!function_exists('str_limit')) {
    function str_limit(?string $text, int $limit = 70)
    {
        return !empty($text) ? Str::limit($text, $limit) : null;
    }
}

if (!function_exists('currency_symbol')) {
    function currency_symbol(?string $code): string
    {
        return match (strtoupper($code)) {
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            default => '',
        };
    }
}

function generateCode()
{
    if (app()->environment('production')) {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    return '123456';
}

if (!function_exists('sendOtp')) {
    /**
     * Send OTP via SMS using SMS Misr service.
     *
     * @param  string  $mobile  The mobile number
     * @param  string  $otp  The OTP code
     * @return bool
     */
    function sendOtp(string $mobile, string $otp): bool
    {
        return app(SmsMisrService::class)->sendOtp($mobile, $otp);
    }
}

if (!function_exists('tenant_setting')) {
    function tenant_setting($key, $default = null)
    {
        if (!tenant()) {
            return $default;
        }

        $tenantId = tenant('id');
        $cacheKey = "tenant_{$tenantId}_setting_{$key}";

        return cache()->remember($cacheKey, 86400, function () use ($key, $default) {
            $setting = \App\Models\SiteSetting::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        });
    }
}


