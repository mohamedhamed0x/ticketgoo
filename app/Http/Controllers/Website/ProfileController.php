<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Services\GraphMailService;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return view('website.profile', ['user' => $request->user()]);
    }

    public function update(Request $request, OtpService $otpService)
    {
        $user = $request->user();

        $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:20'],
            'email' => ['sometimes', 'required', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        $element = null;

        if ($request->filled('name')) {
            $user->name = $request->name;
            $element = __('Name');
        }

        if ($request->filled('phone')) {
            $user->phone = $request->phone;
            $element = __('Phone number');
        }

        if ($request->filled('email')) {
            if ($request->email !== $user->email) {
                $user->pending_email = $request->email;
                $otp = $otpService->issue($user);
                \App\Jobs\SendMailOTPJob::dispatch($user->pending_email, $user->name, $otp);
            } else {
                $user->email = $request->email;
            }
            $element = __('Email');
        }

        $user->save();

        if ($element) {
            toast(__(':element edited successfully', ['element' => $element]), 'success');
        }

        return back();
    }

    public function verifyEmail(Request $request, OtpService $otpService)
    {
        $request->validate([
            'otp' => ['required', 'string'],
        ]);

        $user = $request->user();

        if ($otpService->verify($user, (string) $request->otp) && $user->pending_email) {
            $user->email = $user->pending_email;
            $user->pending_email = null;
            $user->email_verified_at = now();
            $otpService->clear($user);

            toast(__(':element edited successfully', ['element' => __('Email')]), 'success');

            return back();
        }

        return back()->withErrors(['otp' => __('Invalid code')]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = $request->user();
        $user->password = Hash::make($request->password);
        $user->save();

        toast(__(':element edited successfully', ['element' => __('Password')]), 'success');

        return back();
    }
}

