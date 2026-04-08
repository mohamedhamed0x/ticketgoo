<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use App\Services\Recaptcha;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $canSendOtpEmail = $this->canSendOtpEmail();

        if (! $canSendOtpEmail && ! app()->environment('local')) {
            return back()
                ->withInput()
                ->with('error', __('Email verification service is not configured right now. Please contact support.'));
        }

        $fullName = trim((string) $request->input('name', ''));

        if ($fullName === '') {
            $fullName = trim((string) $request->input('first_name', '').' '.(string) $request->input('last_name', ''));
        }

        $request->validate([
            'first_name' => ['required_without:name', 'string', 'max:255'],
            'last_name' => ['required_without:name', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'phone' => ['required', 'string', 'max:20', 'unique:' . User::class],
            'name' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if ($fullName === '') {
            return back()->withErrors(['name' => __('Name is required.')])->withInput();
        }

        $recaptchaSecret = config('services.recaptcha.secret');
        $recaptchaToken = (string) $request->input('g-recaptcha-response', '');
        if (!empty($recaptchaSecret) && $recaptchaToken !== '' && !Recaptcha::verify($recaptchaToken, $request->ip())) {
            return back()->withErrors(['g-recaptcha-response' => __('Captcha verification failed.')])->withInput();
        }

        $user = User::create([
            'name' => $fullName,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make((string) $request->password),
            'terms_accepted' => true,
            'subscribe_to_newsletter' => false,
        ]);

        $code = app(OtpService::class)->issue($user);

        event(new Registered($user));

        if ($canSendOtpEmail) {
            \App\Jobs\SendMailOTPJob::dispatch($user->email, $user->name, $code);
        }

        $request->session()->put('otp_user_id', $user->id);

        $redirect = redirect()->route('website.verify')
            ->with('otp_required', true)
            ->with('email', $user->email);

        if (! $canSendOtpEmail && app()->environment('local')) {
            $redirect->with('warning', __('Email OTP is not configured locally. Use test code: :code', ['code' => $code]));
        }

        return $redirect;
    }

    private function canSendOtpEmail(): bool
    {
        return filled(config('services.graph.tenant_id'))
            && filled(config('services.graph.client_id'))
            && filled(config('services.graph.client_secret'))
            && filled(config('services.graph.user'));
    }
}
