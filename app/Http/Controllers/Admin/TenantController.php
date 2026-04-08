<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tenant;

class TenantController extends Controller
{
    public function index()
    {
        $tenants = Tenant::with('subscriptions')->get();
        
        $totalRevenue = 0; // In reality, query from Stripe or locally aggregated Stripe invoices.
        $activeTenants = $tenants->filter(fn($tenant) => $tenant->subscription('default')?->active())->count();

        return view('admin.tenants.index', compact('tenants', 'totalRevenue', 'activeTenants'));
    }

    public function impersonate($id)
    {
        $tenant = Tenant::findOrFail($id);
        tenancy()->initialize($tenant);
        
        // Impersonate the first user of that tenant as the admin
        // This is a naive impersonation assuming standard auth.
        $user = \App\Models\User::first();
        if ($user) {
            auth()->login($user);
        }

        return redirect()->route('dashboard.home')->with('success', "Impersonating Tenant: {$tenant->id}");
    }
}

