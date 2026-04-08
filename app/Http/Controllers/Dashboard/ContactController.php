<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
#[\Middleware('auth:admin')]
class ContactController extends Controller
{
    public function index(Request $request)
    {
        $contacts = Contact::latest()->paginate(10);
        return view('dashboard.contacts.index', compact('contacts'));
    }
}
