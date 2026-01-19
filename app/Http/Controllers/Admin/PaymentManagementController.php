<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use App\Services\PayTRService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PaymentManagementController extends Controller
{
    /**
     * Display payments list
     */
    public function index()
    {
        $payments = Payment::with('user')
            ->latest()
            ->paginate(20);
        
        return Inertia::render('Admin/Payments/Index', [
            'payments' => $payments,
        ]);
    }
    
    /**
     * Show single payment
     */
    public function show($id)
    {
        $payment = Payment::with('user')->findOrFail($id);
        
        return Inertia::render('Admin/Payments/Show', [
            'payment' => $payment,
        ]);
    }
    
    public function createTest(Request $request)
    {
        $user = User::first(); // Get first user for test
        
        if (!$user) {
            return back()->with('error', 'Kullanıcı bulunamadı.');
        }
        
        // Create payment record first
        $payment = Payment::create([
            'user_id' => $user->id,
            'amount' => 199.00,
            'currency' => 'TRY',
            'provider' => 'paytr',
            'status' => 'pending',
            'provider_reference' => 'TEST' . time() . rand(1000, 9999), // No underscore - alphanumeric only
        ]);
        
        try {
            // Call PayTR to get iframe token
            $paytrService = app(PayTRService::class);
            
            $paymentData = [
                'email' => $user->email,
                'user_name' => $user->name ?? 'Test User',
                'user_phone' => $user->phone ?? '5555555555',
                'user_address' => 'Test Address',
                'amount' => $payment->amount,
                'order_id' => $payment->provider_reference,
                'items' => [
                    [
                        'name' => 'Test Ödeme',
                        'price' => '199.00',
                        'quantity' => 1
                    ]
                ],
            ];
            
            $paytrResponse = $paytrService->createPaymentToken($paymentData);
            
            // Log the response from PayTR
            \Log::info('PayTR Response Received', [
                'response' => $paytrResponse,
                'success' => $paytrResponse['success'] ?? false,
                'has_token' => isset($paytrResponse['token']),
                'has_error' => isset($paytrResponse['error']),
            ]);
            
            // Update payment with PayTR response
            $payment->update([
                'status' => $paytrResponse['success'] ? 'pending' : 'failed',
            ]);
            
            // Return response with PayTR data for console logging
            if ($paytrResponse['success']) {
                \Log::info('Returning success response to frontend');
                return back()->with([
                    'success' => 'Test ödemesi başarıyla oluşturuldu! ID: #' . $payment->id,
                    'paytr_response' => $paytrResponse,
                    'payment_id' => $payment->id,
                    'paytr_token' => $paytrResponse['token'] ?? null,
                ]);
            } else {
                \Log::warning('Returning error response to frontend', ['error' => $paytrResponse['error'] ?? 'Unknown']);
                return back()->with([
                    'error' => 'PayTR hatası: ' . ($paytrResponse['error'] ?? 'Bilinmeyen hata'),
                    'paytr_response' => $paytrResponse,
                    'payment_id' => $payment->id,
                ]);
            }
            
        } catch (\Exception $e) {
            // If PayTR call fails, mark payment as failed and return error
            $payment->update(['status' => 'failed']);
            
            return back()->with([
                'error' => 'PayTR hatası: ' . $e->getMessage(),
                'paytr_error' => [
                    'message' => $e->getMessage(),
                    'payment_id' => $payment->id,
                ]
            ]);
        }
    }
}
