<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;

class StorefrontSettingsController extends Controller
{
    public function index()
    {
        return view('dashboard.storefront-settings.index');
    }

    public function store(Request $request)
    {
        // Must be within a tenant context
        if (!tenant()) {
            return redirect()->back()->with('error', 'Must be configured under a valid tenant context.');
        }

        $validated = $request->validate([
            'settings' => 'array',
            'settings.*' => 'nullable|string',
            'settings_files' => 'array',
            'settings_files.*' => 'nullable|image|mimes:jpg,jpeg,png,svg,webp,ico|max:4096',
        ]);

        $tenantId = tenant('id');

        // Handle string settings
        if (isset($validated['settings'])) {
            foreach ($validated['settings'] as $key => $value) {
                SiteSetting::updateOrCreate(
                    ['tenant_id' => $tenantId, 'key' => $key],
                    ['value' => $value]
                );
                Cache::forget("tenant_{$tenantId}_setting_{$key}");
            }
        }

        // Handle file uploads
        if ($request->hasFile('settings_files')) {
            foreach ($request->file('settings_files') as $key => $file) {
                $path = $file->store("tenant/{$tenantId}/settings", 'public');
                SiteSetting::updateOrCreate(
                    ['tenant_id' => $tenantId, 'key' => $key],
                    ['value' => $path]
                );
                Cache::forget("tenant_{$tenantId}_setting_{$key}");
            }
        }

        return redirect()->back()->with('success', 'Storefront settings updated successfully.');
    }
}

