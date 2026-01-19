<?php

namespace App\Http\Controllers;

use App\Models\FailedPayment;
use App\Models\OtpVerification;
use App\Models\Product;
use App\Models\User;
use App\Services\NetGsmService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;
use App\Models\Theme;
use App\Models\InvitationDesign;

class WizardController extends Controller
{
    protected NetGsmService $netGsm;

    public function __construct(NetGsmService $netGsm)
    {
        $this->netGsm = $netGsm;
    }

    /**
     * Step 1: Event type + Contact info
     */
    public function showStep1(Request $request)
    {
        if ($request->has('theme')) {
            session(['wizard.theme' => $request->query('theme')]);
        }

        return Inertia::render('Wizard/Step1', [
            'wizardData' => session('wizard', []),
        ]);
    }

    public function storeStep1(Request $request)
    {
        $validated = $request->validate([
            'event_type' => 'required|in:dugun,nisan,kina,bekarliga-veda',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        // Check if phone is verified
        $phone = $this->cleanPhone($validated['phone']);
        $otp = OtpVerification::where('phone', $phone)
            ->whereNotNull('verified_at')
            ->where('verified_at', '>', now()->subHour())
            ->first();

        if (!$otp) {
            return back()->withErrors(['phone' => 'Telefon numaranızı doğrulamanız gerekiyor.']);
        }

        // Find or create user IMMEDIATELY after phone verification
        $user = User::where('phone', $phone)->first();
        
        if (!$user) {
            // Create new user with auto-generated password
            $user = User::create([
                'name' => $validated['name'],
                'email' => $phone . '@phone.davetlink.tr',
                'phone' => $phone,
                'password' => Hash::make(Str::random(12)), // Random password
                'plan_slug' => 'temel', // Will be updated after payment
            ]);
            
            event(new Registered($user));
            
            // Send welcome email
            $user->notify(new \App\Notifications\WelcomeNotification());
        }
        
        // Login user
        Auth::login($user);
        
        // Check if user already has premium plan - skip wizard
        if ($user->plan_slug === 'premium') {
            return redirect()->route('dashboard')
                ->with('success', 'Zaten premium üyesiniz! Yeni davetiye oluşturabilirsiniz.');
        }
        
        // Store step1 data
        session(['wizard.step1' => $validated]);
        session(['wizard.user_id' => $user->id]);

        return redirect()->route('wizard.step2');
    }

    /**
     * Send OTP
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
        ]);

        $result = $this->netGsm->sendOtp($request->phone);

        return response()->json($result);
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
            'code' => 'required|string|size:6',
        ]);

        $result = $this->netGsm->verifyOtp($request->phone, $request->code);

        return response()->json($result);
    }

    /**
     * Step 2: Event details (type-specific form)
     */
    public function showStep2()
    {
        $step1 = session('wizard.step1');
        
        if (!$step1) {
            return redirect()->route('wizard.step1');
        }

        return Inertia::render('Wizard/Step2', [
            'eventType' => $step1['event_type'],
            'wizardData' => session('wizard', []),
        ]);
    }

    public function storeStep2(Request $request)
    {
        $step1 = session('wizard.step1');
        $type = $step1['event_type'] ?? 'dugun';

        // Validation based on event type
        $rules = $this->getStep2ValidationRules($type);
        $validated = $request->validate($rules);

        session(['wizard.step2' => $validated]);

        // Create draft event to save user progress
        $user = Auth::user();
        
        if ($user) {
            // Check if we already created a draft for this wizard session
            $existingEventId = session('wizard.event_id');
            
            // Calculate album expiration (30 days after event, but cap to reasonable max)
            $eventDate = \Carbon\Carbon::parse($validated['date']);
            $albumExpiresAt = $eventDate->copy()->addDays(30);
            
            // Cap to MySQL datetime safe maximum (2038-01-18 for 32-bit timestamp compatibility)
            if ($albumExpiresAt->year > 2037) {
                $albumExpiresAt = \Carbon\Carbon::create(2037, 12, 31);
            }
            
            if ($existingEventId) {
                // Update existing draft
                $event = $user->events()->find($existingEventId);
                if ($event && $event->status === 'draft') {
                    $event->update([
                        'title' => $validated['title'],
                        'date' => $validated['date'],
                        'time' => $validated['time'],
                        'location' => [
                            'name' => $validated['location_name'] ?? null,
                            'address' => $validated['location_address'] ?? null,
                        ],
                        'album_expires_at' => $albumExpiresAt,
                    ]);
                }
            } else {
                // Create new draft event
                $slug = Str::slug($validated['title']) . '-' . rand(1000, 9999);
                
                $event = $user->events()->create([
                    'title' => $validated['title'],
                    'type' => $step1['event_type'],
                    'date' => $validated['date'],
                    'time' => $validated['time'],
                    'slug' => $slug,
                    'location' => [
                        'name' => $validated['location_name'] ?? null,
                        'address' => $validated['location_address'] ?? null,
                    ],
                    'status' => 'draft',
                    'album_expires_at' => $albumExpiresAt,
                ]);
                
                // Save event ID to session
                session(['wizard.event_id' => $event->id]);
            }
        }

        return redirect()->route('wizard.step3');
    }

    /**
     * Step 3: Package selection
     */
    public function showStep3()
    {
        if (!session('wizard.step2')) {
            return redirect()->route('wizard.step1');
        }

        $packages = Product::active()->packages()->ordered()->get();

        return Inertia::render('Wizard/Step3', [
            'packages' => $packages,
            'wizardData' => session('wizard', []),
        ]);
    }

    public function storeStep3(Request $request)
    {
        $validated = $request->validate([
            'package_id' => 'required|exists:products,id', 'payment_method' => 'required|in:paytr,bank_transfer',
        ]);

        $package = Product::findOrFail($validated['package_id']);
        session(['wizard.step3' => ['package_id' => $package->id, 'package' => $package],'wizard.payment_method' => $validated['payment_method'],]);

        // If free package, go directly to registration
        if ($package->price <= 0) {
            return redirect()->route('wizard.register');
        }

        // Otherwise, go to payment
        return redirect()->route('wizard.payment');
    }

    /**
     * Payment page
     */
    public function showPayment()
    {
        $step3 = session('wizard.step3');
        
        if (!$step3) {
            return redirect()->route('wizard.step1');
        }

        $wizard = session('wizard');
        $package = Product::find($step3['package_id']);
        $paymentMethod = session('wizard.payment_method', 'paytr');
        
        // If credit card selected but no token yet, generate it NOW
        if ($paymentMethod === 'paytr' && !session('wizard.payment_token') && $package->price > 0) {
            $paytrService = app(\App\Services\PayTRService::class);
            
            $merchantOid = 'WIZ' . time() . rand(1000, 9999);
            
            $paymentData = [
                'amount' => $package->price,
                'order_id' => $merchantOid,
                'user_name' => $wizard['step1']['name'],
                'user_phone' => $wizard['step1']['phone'],
                'email' => Auth::user()->email ?? 'noreply@davetlink.tr',
                'user_address' => 'Türkiye',
                'items' => [[
                    'name' => $package->name . ' Paketi',
                    'price' => $package->price,
                    'quantity' => 1
                ]]
            ];
            
            $result = $paytrService->createPaymentToken($paymentData);
            
            if ($result['success']) {
                $userId = $wizard['user_id'] ?? Auth::id();
                
                $payment = \App\Models\Payment::create([
                    'user_id' => $userId,
                    'product_id' => $package->id,
                    'amount' => $package->price,
                    'currency' => 'TRY',
                    'provider' => 'paytr',
                    'status' => 'pending',
                    'provider_reference' => $merchantOid,
                    'metadata' => [
                        'wizard_data' => $wizard,
                        'event_type' => $wizard['step1']['event_type'] ?? null,
                    ],
                ]);
                
                session([
                    'wizard.payment_token' => $result['token'],
                    'wizard.merchant_oid' => $merchantOid,
                    'wizard.payment_id' => $payment->id,
                ]);
            }
        }

        return Inertia::render('Wizard/Payment', [
            'package' => $package,
            'wizardData' => session('wizard', []),
            'paymentToken' => session('wizard.payment_token'),
            'paymentMethod' => $paymentMethod,
        ]);
    }

    /**
    public function processPayment(Request $request)
    {
        $wizard = session('wizard');
        $package = Product::find($wizard['step3']['package_id']);
        
        $paymentMethod = $request->input('payment_method', 'paytr');
        
        // Save payment details to session
        session(['wizard.payment_method' => $paymentMethod]);

        if ($paymentMethod === 'bank_transfer') {
            // Bank transfer - pending payment status
            session(['wizard.payment_success' => true]);
            session(['wizard.payment_status' => 'pending']);
            return redirect()->route('wizard.register');
        }

        // PayTR Credit Card payment
        if ($paymentMethod === 'paytr' && $package->price > 0) {
            $paytrService = app(\App\Services\PayTRService::class);
            
            // Prepare payment data
            $merchantOid = 'WIZ' . time() . rand(1000, 9999); // Alphanumeric only
            
            $paymentData = [
                'amount' => $package->price,
                'order_id' => $merchantOid,
                'user_name' => $wizard['step1']['name'],
                'user_phone' => $wizard['step1']['phone'],
                'email' => Auth::user()->email ?? 'noreply@davetlink.tr',
                'user_address' => 'Türkiye',
                'items' => [[
                    'name' => $package->name . ' Paketi',
                    'price' => $package->price,
                    'quantity' => 1
                ]]
            ];
            
            // Create PayTR token
            $result = $paytrService->createPaymentToken($paymentData);
            
            if (!$result['success']) {
                return redirect()->route('wizard.payment')
                    ->with('error', $result['error'] ?? 'Ödeme hazırlanamadı.');
            }
            
            // Get user from session (created in step1)
            $userId = $wizard['user_id'] ?? Auth::id();
            
            // Create Payment record IMMEDIATELY so callback can find it
            $payment = \App\Models\Payment::create([
                'user_id' => $userId, // Use actual user ID
                'product_id' => $package->id,
                'amount' => $package->price,
                'currency' => 'TRY',
                'provider' => 'paytr',
                'status' => 'pending',
                'provider_reference' => $merchantOid,
            ]);
            
            // Store payment data in session
            session([
                'wizard.payment_token' => $result['token'],
                'wizard.merchant_oid' => $merchantOid,
                'wizard.payment_id' => $payment->id,
            ]);
            
            // Redirect to payment page to show iframe
            return redirect()->route('wizard.payment');
        }

        // Free package or fallback
        session(['wizard.payment_success' => true]);
        session(['wizard.payment_status' => 'paid']);
        return redirect()->route('wizard.register');
    }

    /**
     * Registration step
     */
    public function showRegister()
    {
        $wizard = session('wizard');
        
        if (!$wizard || !isset($wizard['step1'])) {
            return redirect()->route('wizard.step1');
        }

        // Check if user already exists
        $phone = $this->cleanPhone($wizard['step1']['phone']);
        $existingUser = User::where('phone', $phone)->first();

        return Inertia::render('Wizard/Register', [
            'wizardData' => $wizard,
            'paymentFailed' => session('wizard.payment_failed', false),
            'existingUser' => $existingUser ? [
                'name' => $existingUser->name,
                'email' => $existingUser->email,
            ] : null,
        ]);
    }

    /**
     * Complete registration and create event
     */
    public function completeRegistration(Request $request)
    {
        $wizard = session('wizard');
        $step3 = $wizard['step3'] ?? null;
        $packageId = $step3['package_id'] ?? null;
        $package = $packageId ? Product::find($packageId) : null;

        // User already logged in from step1
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('wizard.step1')->with('error', 'Kullanıcı bulunamadı.');
        }
        
        // Update plan based on selected package (even if free)
        if ($package) {
            $user->update(['plan_slug' => $package->slug]);
        }

        // Payment already associated with user in processPayment
        // Just need to create bank transfer payment if that method was chosen
        if ($package && $package->price > 0 && isset($wizard['payment_method']) && $wizard['payment_method'] === 'bank_transfer') {
            \App\Models\Payment::create([
                'user_id' => $user->id,
                'product_id' => $package->id,
                'amount' => $package->price,
                'currency' => 'TRY',
                'status' => 'pending',
                'provider' => 'bank_transfer',
                'provider_reference' => 'HAVALE_' . $user->phone,
                'metadata' => [
                    'wizard_data' => $wizard,
                ],
            ]);
            
            // Send bank transfer instructions email
            $user->notify(new \App\Notifications\BankTransferInstructionsNotification($package, $package->price));
        }

        // Check if we have a draft event from step 2
        $eventId = $wizard['event_id'] ?? null;
        $event = null;
        
        if ($eventId) {
            // Find existing draft event
            $event = $user->events()->find($eventId);
            
            if ($event && $event->status === 'draft') {
                // Determine final event status based on payment
                $eventStatus = 'published';
                if (($wizard['payment_method'] ?? '') === 'bank_transfer') {
                    $eventStatus = 'pending_payment';
                }
                
                // Update draft to final status
                $event->update(['status' => $eventStatus]);
                
                // Create Invitation Design with selected theme
                $themeSlug = session('wizard.theme', 'minimalist');
                $theme = Theme::where('slug', $themeSlug)->first();
                
                if ($theme && !$event->design) {
                    InvitationDesign::create([
                        'event_id' => $event->id,
                        'theme_id' => $theme->id,
                        'components' => InvitationDesign::$defaultComponents,
                        'enabled_sections' => InvitationDesign::$defaultSections,
                    ]);
                }
                
                \Log::info('Updated draft event to published', ['event_id' => $event->id, 'status' => $eventStatus]);
                
                // Clear wizard session
                session()->forget('wizard');
                
                return redirect()->route('dashboard')
                    ->with('success', 'Tebrikler! Davetiyeniz oluşturuldu.');
            }
        }
        
        // Fallback: Create event if no draft exists (backward compatibility)
        $eventData = $wizard['step2'] ?? null;
        
        if (!$eventData) {
            // If no wizard data, just redirect to dashboard
            session()->forget('wizard');
            return redirect()->route('dashboard')
                ->with('info', 'Davetiye oluşturulamadı. Lütfen destek ile iletişime geçin.');
        }
        
        // Check if event already exists (created by payment callback)
        $existingEvent = $user->events()
            ->where('title', $eventData['title'] ?? '')
            ->where('date', $eventData['date'] ?? '')
            ->first();
            
        if ($existingEvent) {
            // Event already created by callback, just redirect
            \Log::info('Event already created by payment callback, skipping', ['event_id' => $existingEvent->id]);
            session()->forget('wizard');
            return redirect()->route('dashboard')
                ->with('success', 'Tebrikler! Davetiyeniz oluşturuldu.');
        }

        // Create event (for free packages or bank transfers)
        $slug = Str::slug($eventData['title'] ?? $user->name) . '-' . rand(1000, 9999);
        
        // Determine event status based on payment
        $eventStatus = 'published';
        if (($wizard['payment_status'] ?? '') === 'pending') {
            $eventStatus = 'pending_payment';
        }

        // Calculate album expiration with cap
        $eventDate = \Carbon\Carbon::parse($eventData['date']);
        $albumExpiresAt = $eventDate->copy()->addDays(30);
        if ($albumExpiresAt->year > 2037) {
            $albumExpiresAt = \Carbon\Carbon::create(2037, 12, 31);
        }

        $event = $user->events()->create([
            'title' => $eventData['title'] ?? $this->generateEventTitle($wizard['step1']['event_type'], $eventData),
            'type' => $wizard['step1']['event_type'],
            'date' => $eventData['date'],
            'time' => $eventData['time'],
            'slug' => $slug,
            'location' => [
                'name' => $eventData['location_name'] ?? null,
                'address' => $eventData['location_address'] ?? null,
            ],
            'status' => $eventStatus,
            'album_expires_at' => $albumExpiresAt,
        ]);

        // Create Invitation Design with selected theme
        $themeSlug = session('wizard.theme', 'minimalist'); // Default to minimalist
        $theme = Theme::where('slug', $themeSlug)->first();
        
        if ($theme) {
             InvitationDesign::create([
                 'event_id' => $event->id,
                 'theme_id' => $theme->id,
                 'components' => InvitationDesign::$defaultComponents,
                 'enabled_sections' => InvitationDesign::$defaultSections,
             ]);
        }

        // Clear wizard session
        session()->forget('wizard');

        return redirect()->route('dashboard')
            ->with('success', 'Tebrikler! Davetiyeniz oluşturuldu.');
    }

    /**
     * Get validation rules for step 2 based on event type
     */
    protected function getStep2ValidationRules(string $type): array
    {
        return [
            'title' => 'required|string|max:255',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required',
            'location_name' => 'nullable|string|max:255',
            'location_address' => 'nullable|string|max:500',
        ];
    }

    /**
     * Generate event title based on type and data
     */
    protected function generateEventTitle(string $type, array $data): string
    {
        // Use the title field directly if available
        return $data['title'] ?? 'Davetiye';
    }

    /**
     * Clean phone number
     */
    protected function cleanPhone(string $phone): string
    {
        $phone = preg_replace('/\D/', '', $phone);
        if (str_starts_with($phone, '90') && strlen($phone) === 12) {
            $phone = substr($phone, 2);
        }
        if (str_starts_with($phone, '0') && strlen($phone) === 11) {
            $phone = substr($phone, 1);
        }
        return $phone;
    }
}
