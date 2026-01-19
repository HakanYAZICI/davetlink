<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Payment;
use App\Services\PayTRService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UpgradeController extends Controller
{
    /**
     * Show upgrade options page
     */
    public function show()
    {
        $user = auth()->user();
        
        // Get available packages (exclude free)
        $packages = Product::active()
            ->packages()
            ->where('price', '>', 0)
            ->ordered()
            ->get();
        
        return Inertia::render('Upgrade', [
            'packages' => $packages,
            'currentPlan' => $user->plan_slug,
            'paymentToken' => session('upgrade_payment_token'),
        ]);
    }
    
    /**
     * Process upgrade payment
     */
    public function process(Request $request)
    {
        $user = auth()->user();
        
        $validated = $request->validate([
            'package_id' => 'required|exists:products,id',
            'payment_method' => 'required|in:paytr,bank_transfer',
        ]);
        
        $package = Product::findOrFail($validated['package_id']);
        
        // Prevent downgrades
        if ($package->price <= 0) {
            return back()->with('error', 'Geçersiz paket seçimi.');
        }
        
        $paymentMethod = $validated['payment_method'];
        
        if ($paymentMethod === 'bank_transfer') {
            // Create pending payment record
            Payment::create([
                'user_id' => $user->id,
                'product_id' => $package->id,
                'amount' => $package->price,
                'currency' => 'TRY',
                'provider' => 'bank_transfer',
                'status' => 'pending',
                'provider_reference' => 'HAVALE_UPG_' . $user->phone,
            ]);
            
            return redirect()->route('upgrade')
                ->with('info', 'Banka havalesi bilgileriniz kaydedildi. Ödemeniz onaylandığında paketiniz yükseltilecektir.');
        }
        
        // PayTR payment
        if ($paymentMethod === 'paytr') {
            $paytrService = app(PayTRService::class);
            
            $paymentData = [
                'amount' => $package->price,
                'order_id' => 'UPG' . time() . rand(1000, 9999),
                'user_name' => $user->name,
                'user_phone' => $user->phone ?? '5555555555',
                'email' => $user->email,
                'user_address' => 'Türkiye',
                'items' => [[
                    'name' => $package->name . ' Paket Yükseltme',
                    'price' => $package->price,
                    'quantity' => 1
                ]]
            ];
            
            $result = $paytrService->createPaymentToken($paymentData);
            
            if (!$result['success']) {
                return redirect()->route('upgrade')
                    ->with('error', $result['error'] ?? 'Ödeme hazırlanamadı.');
            }
            
            // Store payment data
            session([
                'upgrade_payment_token' => $result['token'],
                'upgrade_merchant_oid' => $result['merchant_oid'],
                'upgrade_package_id' => $package->id,
            ]);
            
            // Create Payment record
            Payment::create([
                'user_id' => $user->id,
                'product_id' => $package->id,
                'amount' => $package->price,
                'currency' => 'TRY',
                'provider' => 'paytr',
                'status' => 'pending',
                'provider_reference' => $paymentData['order_id'],
            ]);
            
            return redirect()->route('upgrade');
        }
        
        return back()->with('error', 'Geçersiz ödeme yöntemi.');
    }
}
