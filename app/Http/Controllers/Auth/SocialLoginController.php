<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class SocialLoginController extends Controller
{
    /**
     * Redirect the user to the provider authentication page.
     */
    public function redirect(Request $request, string $provider)
    {
        if (!in_array($provider, ['google', 'facebook'])) {
            abort(404);
        }

        if (! $this->hasProviderConfig($provider)) {
            Log::warning("Social login config missing for {$provider}");

            return back()->with(
                'social_error',
                __(':provider login is not configured yet. Please contact support.', ['provider' => ucfirst($provider)])
            );
        }

        $redirectTo = $this->normalizeRedirectUrl($request->query('redirect_to'));

        if ($redirectTo) {
            session()->put('url.intended', $redirectTo);
        }

        $driver = Socialite::driver($provider);

        if ($provider === 'facebook') {
            $driver->scopes(['email']);
        }


        return $driver->redirect();
    }

    /**
     * Obtain the user information from provider.
     */
    public function callback(string $provider)
    {
        if (!in_array($provider, ['google', 'facebook'])) {
            abort(404);
        }

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (InvalidStateException $e) {
            Log::warning("Social login state mismatch for {$provider}", [
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('website.login')
                ->with('social_error', __('Login session expired. Please try again.'));
        } catch (\Throwable $e) {
            Log::error("Social login failed for {$provider}", [
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('website.login')
                ->with('social_error', __('Unable to login using :provider.', ['provider' => ucfirst($provider)]));
        }

        $email = $socialUser->getEmail();
        $phone = $socialUser->user['phone']
            ?? $socialUser->user['mobile']
            ?? $socialUser->user['phone_number']
            ?? null;


        $missingEmail = empty($email);
        $missingPhone = empty($phone);

        if ($missingEmail) {
            $email = $socialUser->getId().'@'.$provider.'.local';
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $socialUser->getName() ?? $socialUser->getNickname() ?? 'Guest',
                'phone' => $phone ?? ('tmp-'.Str::uuid()),
                'password' => Hash::make(Str::random(16)),
                'terms_accepted' => true,
                'subscribe_to_newsletter' => false,
                'email_verified_at' => $missingEmail ? null : now(),
            ]
        );

        if (!$missingEmail && is_null($user->email_verified_at)) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        Auth::login($user);

        $eventId = session('cart_event_id');
        $hasIntendedUrl = !empty(session()->get('url.intended'));

        if ($missingEmail || $missingPhone) {
            $defaultRedirect = $eventId
                ? route('ticket.contact-info', ['event' => $eventId])
                : route('website.profile');

            return redirect()->intended($defaultRedirect)
                ->with('status', __('You must complete your information.'));
        }

        if (!$hasIntendedUrl && $eventId) {
            return redirect()->route('ticket.contact-info', ['event' => $eventId]);
        }

        return redirect()->intended('/');
    }

    protected function normalizeRedirectUrl(?string $redirectTo): ?string
    {
        if (empty($redirectTo)) {
            return null;
        }

        if (Str::startsWith($redirectTo, ['http://', 'https://'])) {
            $appUrl = rtrim(config('app.url') ?? url('/'), '/');

            return Str::startsWith($redirectTo, $appUrl) ? $redirectTo : null;
        }

        if (Str::startsWith($redirectTo, '/')) {
            return url($redirectTo);
        }

        return null;
    }

    protected function hasProviderConfig(string $provider): bool
    {
        $config = config("services.{$provider}");

        return !empty($config['client_id'])
            && !empty($config['client_secret'])
            && !empty($config['redirect']);
    }
}
