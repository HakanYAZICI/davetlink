<?php

namespace App\Modules\Billing\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function pricing()
    {
        return \Inertia\Inertia::render('Billing/Pricing', [
            'packages' => \App\Models\Product::active()
                ->packages()
                ->ordered()
                ->get()
        ]);
    }

    public function checkout(Request $request, $productId)
    {
        $product = \App\Models\Product::findOrFail($productId);

        // MOCK PAYMENT PROCESS
        // In real world, redirect to PayTR/Iyzico here.
        // For MVP, we auto-approve.

        $user = auth()->user();

        // Create Payment Record
        $payment = \App\Modules\Billing\Models\Payment::create([
            'user_id' => $user->id,
            'amount' => $product->price,
            'currency' => 'TRY',
            'status' => 'paid',
            'provider' => 'mock_provider',
            'provider_reference' => 'mock_' . uniqid(),
        ]);

        // Create Subscription (keeping Plan model for backward compatibility)
        // In the future, this could be refactored to use Product directly
        \App\Modules\Billing\Models\Subscription::create([
            'user_id' => $user->id,
            'plan_id' => null, // No longer mapping to plans table
            'status' => 'active',
            'ends_at' => null, 
        ]);

        return redirect()->route('billing.success')->with('success', 'Ödeme başarılı! Paketiniz hesabınıza tanımlandı.');
    }

    public function success()
    {
        return \Inertia\Inertia::render('Billing/Success');
    }
}
