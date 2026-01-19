<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PayTRService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    private PayTRService $paytrService;

    public function __construct(PayTRService $paytrService)
    {
        $this->paytrService = $paytrService;
    }

    /**
     * Payment success page
     */
    public function success(Request $request)
    {
        $merchantOid = $request->get('merchant_oid');
        
        \Log::info('Payment Success Called', [
            'merchant_oid' => $merchantOid,
            'has_wizard_session' => session()->has('wizard'),
        ]);
        
        if ($merchantOid) {
            $payment = Payment::where('provider_reference', $merchantOid)->first();
            
            \Log::info('Payment Found', [
                'found' => !!$payment,
                'paid' => $payment ? $payment->isPaid() : false,
                'payable_type' => $payment->payable_type ?? null,
            ]);
            
            if ($payment && $payment->isPaid()) {
                // Determine redirect based on payable type or context
                if ($payment->payable_type === 'App\\Modules\\Event\\Models\\Event') {
                    return redirect()->route('wizard.register')
                        ->with('success', 'Ödemeniz başarıyla alındı!');
                } elseif ($payment->payable_type === 'App\\Models\\FlowerOrder') {
                    session()->forget('flower_order_id');
                    return redirect()->route('flower.order.success', [
                        'slug' => $payment->payable->event->slug,
                        'orderNumber' => $payment->payable->order_number
                    ]);
                } elseif ($payment->payable_type === 'App\\Models\\User') {
                    return redirect()->route('dashboard')
                        ->with('success', 'Paketiniz başarıyla yükseltildi!');
                }
                
                // Check if this is a wizard payment (no payable_type yet)
                if (!$payment->payable_type && session()->has('wizard')) {
                    \Log::info('Redirecting to wizard.register');
                    return redirect()->route('wizard.register')
                        ->with('success', 'Ödemeniz başarıyla alındı!');
                }
            }
        }
        
        \Log::info('Falling back to generic success page');
        // Generic success page
        return inertia('Payment/Success', [
            'message' => 'Ödemeniz başarıyla alındı. Onay e-postasını kısa süre içinde alacaksınız.'
        ]);
    }

    /**
     * Payment failure page
     */
    public function fail(Request $request)
    {
        $merchantOid = $request->get('merchant_oid');
        
        if ($merchantOid) {
            $payment = Payment::where('merchant_oid', $merchantOid)->first();
            
            if ($payment) {
                $payment->markAsFailed('User cancelled or payment failed');
                
                // Redirect back to payment page
                if ($payment->payable_type === 'App\\Modules\\Event\\Models\\Event') {
                    return redirect()->route('wizard.payment')
                        ->with('error', 'Ödeme başarısız oldu. Lütfen tekrar deneyin.');
                } elseif ($payment->payable_type === 'App\\Models\\FlowerOrder') {
                    return redirect()->route('flower.checkout', $payment->payable->event->slug)
                        ->with('error', 'Ödeme başarısız oldu. Lütfen tekrar deneyin.');
                }
            }
        }
        
        // Generic failure page
        return inertia('Payment/Fail', [
            'message' => 'Ödeme işlemi tamamlanamadı. Lütfen tekrar deneyin.'
        ]);
    }

    /**
     * PayTR IPN callback endpoint
     * This receives POST notifications from PayTR
     */
    public function callback(Request $request)
    {
        try {
            Log::info('PayTR Callback Received', ['data' => $request->all()]);
            
            // Verify callback authenticity
            $verification = $this->paytrService->verifyCallback($request->all());
            
            if (!$verification['valid']) {
                Log::warning('Invalid PayTR callback received', ['data' => $request->all()]);
                return response('FAILED', 400);
            }
            
            // Find payment by provider_reference (merchant_oid)
            $payment = Payment::where('provider_reference', $verification['merchant_oid'])->first();
            
            if (!$payment) {
                Log::error('Payment not found for PayTR callback', ['merchant_oid' => $verification['merchant_oid']]);
                return response('FAILED', 404);
            }
            
            // Update payment status
            if ($verification['status'] === 'paid') {
                $payment->update([
                    'status' => 'paid',
                    'transaction_id' => $verification['transaction_id'] ?? null,
                    'paid_at' => now(),
                ]);
                
                // CRITICAL: Update user's plan based on the purchased package
                if ($payment->product_id && $payment->user_id) {
                    $product = \App\Models\Product::find($payment->product_id);
                    if ($product && $product->slug) {
                        $user = \App\Models\User::find($payment->user_id);
                        if ($user) {
                            $user->update(['plan_slug' => $product->slug]);
                            
                            // Send payment success email
                            $user->notify(new \App\Notifications\PaymentSuccessNotification($payment));
                            
                            // CRITICAL: Create event if wizard data exists in metadata
                            if ($payment->metadata && isset($payment->metadata['wizard_data'])) {
                                $this->createEventFromWizardData($user, $payment->metadata['wizard_data']);
                            }
                        }
                        
                        Log::info('User plan updated from payment', [
                            'user_id' => $payment->user_id,
                            'new_plan' => $product->slug,
                            'product_id' => $product->id,
                            'product_name' => $product->name
                        ]);
                    }
                }
                
                Log::info('Payment marked as paid', [
                    'payment_id' => $payment->id,
                    'provider_reference' => $payment->provider_reference,
                    'transaction_id' => $verification['transaction_id']
                ]);
                
            } else {
                $payment->update(['status' => 'failed']);
                
                Log::warning('Payment failed', [
                    'payment_id' => $payment->id,
                    'provider_reference' => $payment->provider_reference
                ]);
            }
            
            // Must return OK for PayTR
            return response('OK', 200);
            
        } catch (\Exception $e) {
            Log::error('PayTR callback exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response('FAILED', 500);
        }
    }

    /**
     * Create event from wizard data stored in payment metadata
     */
    protected function createEventFromWizardData($user, array $wizardData)
    {
        try {
            Log::info('Creating event from wizard data', ['user_id' => $user->id]);
            
            // Check if event already exists for this user with same data (avoid duplicates)
            $eventData = $wizardData['step2'] ?? null;
            if (!$eventData) {
                Log::warning('No event data in wizard metadata');
                return;
            }
            
            // Check if event was already created
            $existingEvent = $user->events()
                ->where('title', $eventData['title'] ?? '')
                ->where('date', $eventData['date'] ?? '')
                ->first();
                
            if ($existingEvent) {
                Log::info('Event already exists, skipping creation', ['event_id' => $existingEvent->id]);
                return;
            }
            
            $slug = \Illuminate\Support\Str::slug($eventData['title'] ?? $user->name) . '-' . rand(1000, 9999);
            
            $event = $user->events()->create([
                'title' => $eventData['title'] ?? 'Davetiye',
                'type' => $wizardData['step1']['event_type'] ?? 'dugun',
                'date' => $eventData['date'],
                'time' => $eventData['time'],
                'slug' => $slug,
                'location' => [
                    'name' => $eventData['location_name'] ?? null,
                    'address' => $eventData['location_address'] ?? null,
                ],
                'status' => 'published',
                'album_expires_at' => \Carbon\Carbon::parse($eventData['date'])->addDays(30),
            ]);
            
            // Create Invitation Design with selected theme
            $themeSlug = $wizardData['theme'] ?? 'minimalist';
            $theme = \App\Models\Theme::where('slug', $themeSlug)->first();
            
            if ($theme) {
                \App\Models\InvitationDesign::create([
                    'event_id' => $event->id,
                    'theme_id' => $theme->id,
                    'components' => \App\Models\InvitationDesign::$defaultComponents,
                    'enabled_sections' => \App\Models\InvitationDesign::$defaultSections,
                ]);
            }
            
            Log::info('Event created from wizard data', [
                'event_id' => $event->id,
                'user_id' => $user->id,
                'title' => $event->title
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to create event from wizard data', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
