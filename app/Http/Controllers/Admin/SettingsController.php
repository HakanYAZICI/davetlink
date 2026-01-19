<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'default_mail_provider' => Setting::get('default_mail_provider', 'failover'),
        ];

        return Inertia::render('Admin/Settings', [
            'settings' => $settings,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'default_mail_provider' => 'required|in:resend,sender,failover',
        ]);

        foreach ($validated as $key => $value) {
            Setting::set($key, $value);
        }

        // Clear settings cache
        Setting::clearCache();

        return redirect()->back()->with('success', 'Ayarlar güncellendi');
    }
}
