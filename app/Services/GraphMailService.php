<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GraphMailService
{
    /**
     * Send an email via Microsoft Graph API.
     *
     * @param  string|array  $to
     * @param  string  $subject
     * @param  string  $body
     * @param  array  $attachments
     * @return bool
     */
    public function sendMail($to, string $subject, string $body, array $attachments = [], bool $throw = false): bool
    {
        if (app()->environment('testing')) {
            return true;
        }

        $recipients = collect(is_array($to) ? $to : [$to])
            ->map(fn ($email) => ['emailAddress' => ['address' => $email]])
            ->all();

        $contentType = strip_tags($body) !== $body ? 'HTML' : 'Text';

        $message = [
            'message' => [
                'subject' => $subject,
                'body' => [
                    'contentType' => $contentType,
                    'content' => $body,
                ],
                'toRecipients' => $recipients,
            ],
            'saveToSentItems' => 'false',
        ];

        if ($attachments) {
            $message['message']['attachments'] = collect($attachments)->map(function ($file) {
                return [
                    '@odata.type' => '#microsoft.graph.fileAttachment',
                    'name' => basename($file),
                    'contentBytes' => base64_encode(file_get_contents($file)),
                ];
            })->all();
        }

        try {
            $token = $this->getAccessToken();
            $user = config('services.graph.user');

            $response = Http::retry(3, 250, function ($exception) {
                return $exception instanceof ConnectionException;
            })
                ->withToken($token)
                ->post("https://graph.microsoft.com/v1.0/users/{$user}/sendMail", $message);

            if (!$response->successful()) {
                Log::error('Graph API sendMail failed', [
                    'to' => is_array($to) ? $to : [$to],
                    'subject' => $subject,
                    'status' => $response->status(),
                    'response' => $response->body(),
                ]);

                if ($throw) {
                    throw new \RuntimeException('Failed to send mail via Graph API.');
                }

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            Log::error('Graph API sendMail exception', [
                'to' => is_array($to) ? $to : [$to],
                'subject' => $subject,
                'error' => $e->getMessage(),
            ]);

            if ($throw) {
                throw $e;
            }

            return false;
        }
    }

    protected function getAccessToken(): string
    {
        return Cache::remember('graph_mail_access_token', now()->addMinutes(50), function () {
            $tenantId = config('services.graph.tenant_id');
            $clientId = config('services.graph.client_id');
            $clientSecret = config('services.graph.client_secret');

            $response = Http::asForm()->post(
                "https://login.microsoftonline.com/{$tenantId}/oauth2/v2.0/token",
                [
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                    'scope' => 'https://graph.microsoft.com/.default',
                    'grant_type' => 'client_credentials',
                ]
            );

            if (!$response->successful()) {
                Log::error('Graph API token request failed', ['response' => $response->body()]);
                throw new \RuntimeException('Unable to retrieve access token from Graph API.');
            }

            return (string) $response->json('access_token');
        });
    }
}
