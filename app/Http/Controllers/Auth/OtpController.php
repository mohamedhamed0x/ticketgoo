<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use App\Services\PaidCheckoutService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class OtpController extends Controller
{
    public function show(Request $request, OtpService $otpService): View|RedirectResponse
    {
        $userId = (int) $request->session()->get('otp_user_id');

        if ($userId <= 0) {
            return redirect()->route('website.login')
                ->with('error', __('Please login first to receive your verification code.'));
        }

        $user = User::find($userId);
        if (! $user) {
            $request->session()->forget(['otp_user_id', 'otp_required', 'email']);

            return redirect()->route('website.login')
                ->with('error', __('Your verification session expired. Please login again.'));
        }

        $request->session()->put('otp_required', true);
        $request->session()->put('email', $user->email);

        // If OTP is expired or missing, issue a new code and queue a fresh email.
        if (empty($user->otp_expires_at) || now()->greaterThan($user->otp_expires_at)) {
            $code = $otpService->issue($user);

            if ($this->canSendOtpEmail()) {
                \App\Jobs\SendMailOTPJob::dispatch($user->email, $user->name, $code);

                return view('website.auth.verify')
                    ->with('success', __('A new verification code was sent to your email.'));
            }

            if (! app()->environment('local')) {
                return redirect()->route('website.login')
                    ->with('error', __('Email verification service is not configured right now. Please contact support.'));
            }

            return view('website.auth.verify')
                ->with('warning', __('Email OTP is not configured locally. Use test code: :code', ['code' => $code]));
        }

        return view('website.auth.verify');
    }

    public function verify(Request $request, OtpService $otpService, PaidCheckoutService $paidCheckoutService)
    {
        $request->validate([
            'code' => ['required','string'],
        ]);

        $userId = $request->session()->get('otp_user_id');
        $user = User::find($userId);

        if (! $user) {
            return back()->withErrors(['code' => 'Invalid user.']);
        }

        if ($otpService->verify($user, (string) $request->code)) {
            $user->email_verified_at = now();
            $otpService->clear($user);

            $remember = (bool) $request->session()->pull('otp_remember', true);

            $eventId = $request->session()->get('cart_event_id');
            $cart = $request->session()->get('cart');
            $promo = $request->session()->get('promo');

            Auth::login($user, $remember);
            Cookie::queue(cookie('ticketgoo_login_email', $user->email, 60 * 24 * 30));
            Cookie::queue(cookie('ticketgoo_login_remember', $remember ? '1' : '0', 60 * 24 * 30));

            $request->session()->forget('otp_user_id');

            if (! is_null($cart)) {
                $request->session()->put('cart', $cart);
            }

            if (! is_null($eventId)) {
                $request->session()->put('cart_event_id', $eventId);
            }

            if (! is_null($promo)) {
                $request->session()->put('promo', $promo);
            }

            $paidCheckoutToken = (string) $request->session()->pull('paid_checkout_token', '');
            $request->session()->forget('paid_checkout_email');

            if ($paidCheckoutToken !== '') {
                $order = $paidCheckoutService->finalizePaidCheckout($paidCheckoutToken, $user);

                if ($order) {
                    $request->session()->forget(['cart', 'cart_event_id', 'promo']);

                    return redirect()->route('orders.show', $order)
                        ->with('success', __('Payment confirmed successfully.'));
                }

                return redirect()->route('website.tickets-history')
                    ->with('error', __('Payment succeeded, but we could not attach your order yet. Please contact support.'));
            }

            if ($eventId) {
                return redirect()->to(route('ticket.contact-info', ['event' => $eventId]));
            }

            return redirect()->intended('/');
        }

        return back()->withErrors(['code' => 'Invalid code'])->with('otp_required', true)->with('email', $user->email);
    }

    public function resend(Request $request, OtpService $otpService)
    {
        $userId = $request->session()->get('otp_user_id');
        $user = User::find($userId);
        if (! $user) {
            return back()->with('error', __('Session expired. Please register again.'));
        }

        $code = $otpService->issue($user);

        if ($this->canSendOtpEmail()) {
            \App\Jobs\SendMailOTPJob::dispatch($user->email, $user->name, $code);

            return back()
                ->with('otp_required', true)
                ->with('email', $user->email)
                ->with('success', __('A new verification code was sent to your email.'));
        }

        if (! app()->environment('local')) {
            return back()->with('error', __('Email verification service is not configured right now. Please contact support.'));
        }

        return back()
            ->with('otp_required', true)
            ->with('email', $user->email)
            ->with('warning', __('Email OTP is not configured locally. Use test code: :code', ['code' => $code]));
    }

    private function canSendOtpEmail(): bool
    {
        return filled(config('services.graph.tenant_id'))
            && filled(config('services.graph.client_id'))
            && filled(config('services.graph.client_secret'))
            && filled(config('services.graph.user'));
    }
}

