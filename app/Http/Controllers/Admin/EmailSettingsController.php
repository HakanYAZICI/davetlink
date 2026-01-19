<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;

class EmailSettingsController extends Controller
{
    public function index()
    {
        $settings = EmailSetting::current();
        
        return Inertia::render('Admin/EmailSettings', [
            'settings' => [
                'provider' => $settings->provider,
                'from_address' => $settings->from_address,
                'from_name' => $settings->from_name,
                'backup_enabled' => $settings->backup_enabled,
                'resend_configured' => !empty($settings->resend_api_key),
                'sender_configured' => !empty($settings->sender_api_key),
            ],
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'provider' => 'required|in:resend,sender,failover',
            'resend_api_key' => 'nullable|string',
            'sender_api_key' => 'nullable|string',
            'from_address' => 'required|email',
            'from_name' => 'required|string|max:255',
            'backup_enabled' => 'boolean',
        ]);

        $settings = EmailSetting::first();
        
        if (!$settings) {
            $settings = EmailSetting::create($validated);
        } else {
            // Only update API keys if provided
            if (empty($validated['resend_api_key'])) {
                unset($validated['resend_api_key']);
            }
            if (empty($validated['sender_api_key'])) {
                unset($validated['sender_api_key']);
            }
            
            $settings->update($validated);
        }

        return redirect()->back()->with('success', 'Email ayarları güncellendi');
    }

    public function test(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        try {
            Mail::raw('Bu DavetLink test email\'idir. Email sisteminiz çalışıyor!', function($message) use ($request) {
                $message->to($request->email)
                       ->subject('DavetLink Test Email - ' . date('H:i:s'));
            });

            return response()->json([
                'success' => true,
                'message' => 'Test email gönderildi!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Hata: ' . $e->getMessage(),
            ], 500);
        }
    }
}
