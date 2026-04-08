<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class SiteSettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::pluck('value', 'key')->toArray();

        return view('dashboard.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except('_token', '_method');

        foreach ($data as $key => $value) {
            SiteSetting::updateOrCreate(
                [
                    'key' => $key,
                    'tenant_id' => tenant('id') ?? null,
                ],
                ['value' => $value]
            );
        }

        return back()->with('success', __('Settings updated successfully.'));
    }
}