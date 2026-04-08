<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Services\Recaptcha;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display the contact form.
     */
    public function show()
    {
        return view('website.contact');
    }

    /**
     * Handle an incoming contact request.
     */
    public function submit(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'message' => ['required', 'string'],
            'g-recaptcha-response' => ['required'],
        ]);

        if (!Recaptcha::verify($request->input('g-recaptcha-response'), $request->ip())) {
            return back()->withErrors(['g-recaptcha-response' => __('Captcha verification failed.')])->withInput();
        }

        Contact::create($request->only('name', 'email', 'message'));

        return back()->with('status', __('Your message has been sent!'));
    }
}
