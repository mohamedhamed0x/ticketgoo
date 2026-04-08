<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\OtpService;
use App\Services\PaidCheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class AuthenticatedSessionController extends Controller
{
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request, PaidCheckoutService $paidCheckoutService): RedirectResponse
    {
        $redirectTo = $this->normalizeRedirectUrl($request->input('redirect_to'));
        $remember = $request->boolean('remember');
        $paidCheckoutToken = trim((string) $request->input('paid_checkout_token', ''));
        $paidCheckoutEmail = trim((string) $request->input('paid_checkout_email', ''));

        if ($paidCheckoutToken === '') {
            $paidCheckoutToken = trim((string) $request->session()->get('paid_checkout_token', ''));
        }

        if ($paidCheckoutEmail === '') {
            $paidCheckoutEmail = trim((string) $request->session()->get('paid_checkout_email', ''));
        }

        if ($paidCheckoutToken !== '') {
            $request->session()->put('paid_checkout_token', $paidCheckoutToken);
        }

        if ($paidCheckoutEmail !== '') {
            $request->session()->put('paid_checkout_email', $paidCheckoutEmail);
        }

        if ($redirectTo) {
            $request->session()->put('url.intended', $redirectTo);
        }

        $request->authenticate();

        $user = $request->user();

        if (is_null($user->email_verified_at)) {
            $canSendOtpEmail = $this->canSendOtpEmail();

            if (! $canSendOtpEmail && ! app()->environment('local')) {
                Auth::logout();

                return back()->with('error', __('Email verification service is not configured right now. Please contact support.'));
            }

            $code = app(OtpService::class)->issue($user);

            if ($canSendOtpEmail) {
                \App\Jobs\SendMailOTPJob::dispatch($user->email, $user->name, $code);
            }

            Auth::logout();
            $request->session()->put('otp_user_id', $user->id);
            $request->session()->put('otp_remember', $remember);

            if ($paidCheckoutToken !== '') {
                $request->session()->put('paid_checkout_token', $paidCheckoutToken);
            }

            if ($paidCheckoutEmail !== '') {
                $request->session()->put('paid_checkout_email', $paidCheckoutEmail);
            }

            $redirect = back()->with('otp_required', true)->with('email', $user->email);

            if (! $canSendOtpEmail && app()->environment('local')) {
                $redirect->with('warning', __('Email OTP is not configured locally. Use test code: :code', ['code' => $code]));
            }

            return $redirect;
        }

        $eventId = $request->session()->get('cart_event_id');
        $request->session()->regenerate();

        if ($paidCheckoutToken !== '') {
            $request->session()->put('paid_checkout_token', $paidCheckoutToken);
        }

        if ($paidCheckoutEmail !== '') {
            $request->session()->put('paid_checkout_email', $paidCheckoutEmail);
        }

        $this->queueLoginHintCookies($user->email, $remember);

        $paidCheckoutRedirect = $this->resolvePaidCheckoutRedirect($request, $paidCheckoutService);
        if ($paidCheckoutRedirect) {
            return $paidCheckoutRedirect;
        }

        if ($eventId) {
            return redirect()->to(route('ticket.contact-info', ['event' => $eventId]));
        }

        return redirect()->intended('/');
    }

    private function normalizeRedirectUrl(?string $redirectTo): ?string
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

    private function canSendOtpEmail(): bool
    {
        return filled(config('services.graph.tenant_id'))
            && filled(config('services.graph.client_id'))
            && filled(config('services.graph.client_secret'))
            && filled(config('services.graph.user'));
    }

    private function resolvePaidCheckoutRedirect(Request $request, PaidCheckoutService $paidCheckoutService): ?RedirectResponse
    {
        $checkoutToken = (string) $request->session()->pull('paid_checkout_token', '');
        $request->session()->forget('paid_checkout_email');

        if ($checkoutToken === '') {
            return null;
        }

        $order = $paidCheckoutService->finalizePaidCheckout($checkoutToken, $request->user());
        if (! $order) {
            return redirect()->route('website.tickets-history')
                ->with('error', __('Payment succeeded, but we could not attach your order yet. Please contact support.'));
        }

        $request->session()->forget(['cart', 'cart_event_id', 'promo']);

        return redirect()->route('orders.show', $order)
            ->with('success', __('Payment confirmed successfully.'));
    }

    private function queueLoginHintCookies(string $email, bool $remember): void
    {
        Cookie::queue(cookie('ticketgoo_login_email', $email, 60 * 24 * 30));
        Cookie::queue(cookie('ticketgoo_login_remember', $remember ? '1' : '0', 60 * 24 * 30));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
