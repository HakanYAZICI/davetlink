<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SeoPageController;
use App\Http\Controllers\ImpersonationController;
use App\Models\Product;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

require app_path('Modules/Event/routes.php');
require app_path('Modules/Dealer/routes.php');
require app_path('Modules/Guest/routes.php');
require app_path('Modules/Billing/routes.php');

use App\Http\Controllers\LandingController;
use App\Http\Controllers\WizardController;

Route::get('/', [LandingController::class, 'index'])->name('home');

// Wizard routes for invitation creation
Route::prefix('wizard')->name('wizard.')->controller(WizardController::class)->group(function () {
    Route::get('/step-1', 'showStep1')->name('step1');
    Route::post('/step-1', 'storeStep1');
    Route::post('/send-otp', 'sendOtp')->name('send-otp');
    Route::post('/verify-otp', 'verifyOtp')->name('verify-otp');
    Route::get('/step-2', 'showStep2')->name('step2');
    Route::post('/step-2', 'storeStep2');
    Route::get('/step-3', 'showStep3')->name('step3');
    Route::post('/step-3', 'storeStep3');
    Route::get('/payment', 'showPayment')->name('payment');
    Route::post('/payment', 'processPayment')->name('processPayment');
    Route::get('/register', 'showRegister')->name('register');
    Route::post('/register', 'completeRegistration');
});

Route::get('/debug-path', function () {
    $manifestPath = public_path('build/manifest.json');
    return [
        'public_path' => public_path(),
        'manifest_path' => $manifestPath,
        'manifest_exists' => file_exists($manifestPath),
        'manifest_content_sample' => file_exists($manifestPath) ? substr(file_get_contents($manifestPath), 0, 500) : null,
    ];
});
Route::get('/dugun-davetiyesi', [LandingController::class, 'wedding'])->name('landing.wedding');
Route::get('/nisan-davetiyesi', [LandingController::class, 'engagement'])->name('landing.engagement');
Route::get('/dogum-gunu-davetiyesi', [LandingController::class, 'birthday'])->name('landing.birthday');
Route::get('/sunnet-davetiyesi', [LandingController::class, 'circumcision'])->name('landing.circumcision');
Route::get('/kina-davetiyesi', [LandingController::class, 'henna'])->name('landing.henna');
Route::get('/bekarliga-veda-davetiyesi', [LandingController::class, 'bachelor'])->name('landing.bachelor');

Route::controller(LandingController::class)->name('public.')->group(function () {
    Route::get('/nasil-calisir', 'howItWorks')->name('how-it-works');
    Route::get('/ozellikler', 'features')->name('features');
    Route::get('/fiyatlandirma', 'pricing')->name('pricing');
    Route::get('/sss', 'faq')->name('faq');
    Route::get('/hakkimizda', 'about')->name('about');
    Route::get('/iletisim', 'contact')->name('contact');
    Route::get('/gizlilik-politikasi', 'privacy')->name('privacy');
    Route::get('/kullanim-kosullari', 'terms')->name('terms');
    Route::get('/iptal-ve-iade', 'refund')->name('refund');
    // Sample invitation pages
    Route::get('/ornek/dugun', 'sampleWedding')->name('sample.wedding');
    Route::get('/ornek/nisan', 'sampleEngagement')->name('sample.engagement');
    Route::get('/ornek/dogum-gunu', 'sampleBirthday')->name('sample.birthday');
    Route::get('/ornek/sunnet', 'sampleCircumcision')->name('sample.circumcision');
    Route::get('/ornek/liquid-glass', 'sampleLiquidGlass')->name('sample.liquid-glass');
    // New themed invitation samples
    Route::get('/ornek/watercolor', 'sampleWatercolor')->name('sample.watercolor');
    Route::get('/ornek/dark-luxury', 'sampleDarkLuxury')->name('sample.dark-luxury');
    Route::get('/ornek/art-deco', 'sampleArtDeco')->name('sample.art-deco');
    Route::get('/ornek/boho', 'sampleBoho')->name('sample.boho');
    Route::get('/ornek/minimalist', 'sampleMinimalist')->name('sample.minimalist');
    Route::get('/ornek/simple', 'sampleSimple')->name('sample.simple');
    Route::get('/ornek/neon', 'sampleNeon')->name('sample.neon');
    Route::get('/ornek/oriental', 'sampleOriental')->name('sample.oriental');
    Route::get('/ornek/fairytale', 'sampleFairytale')->name('sample.fairytale');
    // Professional templates
    Route::get('/ornek/classic-palace', 'sampleClassicPalace')->name('sample.classic-palace');
    Route::get('/ornek/soft-floral', 'sampleSoftFloral')->name('sample.soft-floral');
    Route::get('/ornek/bokeh-light', 'sampleBokehLight')->name('sample.bokeh-light');
    Route::get('/ornek/elegant-cream', 'sampleElegantCream')->name('sample.elegant-cream');
    Route::get('/ornek/romantic', 'sampleRomantic')->name('sample.romantic');
    // Henna & Bachelorette Party Templates
    Route::get('/ornek/henna-simple', 'sampleHennaSimple')->name('sample.henna-simple');
    Route::get('/ornek/henna-turkish', 'sampleHennaTurkish')->name('sample.henna-turkish');
    Route::get('/ornek/henna-modern', 'sampleHennaModern')->name('sample.henna-modern');
    Route::get('/ornek/henna-glam', 'sampleHennaGlam')->name('sample.henna-glam');
    Route::get('/ornek/henna-bohemian', 'sampleHennaBohemian')->name('sample.henna-bohemian');
    Route::get('/ornek/henna-elegant', 'sampleHennaElegant')->name('sample.henna-elegant');
    Route::get('/ornek/bachelor-chic', 'sampleBachelorChic')->name('sample.bachelor-chic');
    Route::get('/ornek/bachelor-neon', 'sampleBachelorNeon')->name('sample bachelor-neon');
    Route::get('/ornek/bachelor-gold', 'sampleBachelorGold')->name('sample.bachelor-gold');
    Route::get('/ornek/bachelor-tropical', 'sampleBachelorTropical')->name('sample.bachelor-tropical');
    Route::get('/ornek/bachelor-pink', 'sampleBachelorPink')->name('sample.bachelor-pink');
    Route::get('/ornek/bachelor-vintage', 'sampleBachelorVintage')->name('sample.bachelor-vintage');
    // Designs gallery pages
    Route::get('/online-nisan-ve-dugun-davetiyeleri', 'weddingEngagementDesigns')->name('wedding-engagement-designs');
    Route::get('/online-bekarliga-veda-ve-kina-gecesi-davetiyeleri', 'partyDesigns')->name('party-designs');
    // NEW: Dynamic theme demo (TheKnot style)
    Route::get('/tema/{slug}', 'sampleTheme')->name('theme.demo');
});

// Partner Application Routes (Public)
Route::controller(\App\Http\Controllers\PartnerApplicationController::class)->prefix('partner-basvuru')->name('partner.')->group(function () {
    Route::get('/', 'create')->name('apply');
    Route::post('/', 'store')->name('apply.store');
    Route::get('/basarili', 'success')->name('success');
});

// Payment Success/Fail Routes (Web - requires session)
Route::controller(\App\Http\Controllers\PaymentController::class)->prefix('payment')->name('payment.')->group(function () {
    // Callback is in api.php (no CSRF/session)
    Route::get('/success', 'success')->name('success');
    Route::get('/fail', 'fail')->name('fail');
});


Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->hasRole('dealer')) {
        return redirect()->route('dealer.dashboard');
    }

    if ($user->hasRole('moderator')) {
        return redirect()->route('moderator.dashboard');
    }

    // Regular user dashboard
    $events = $user->events()->with(['photos', 'guests'])->latest()->get();
    $packages = \App\Models\Product::active()->packages()->ordered()->get();
    
    return Inertia::render('Dashboard', [
        'events' => $events,
        'packages' => $packages,
        'userPlan' => $user->plan_slug,
        'stats' => [
            'total_events' => $user->events()->count(),
            'total_guests' => $user->events()->withCount('guests')->get()->sum('guests_count'),
            'confirmed_guests' => $user->events()->with('guests')->get()->sum(fn($e) => $e->guests->where('status', 'confirmed')->count()),
            'total_photos' => $user->events()->withCount('photos')->get()->sum('photos_count'),
        ],
    ]);
})->middleware(['auth', 'verified_or_impersonating'])->name('dashboard');

// Role-based Dashboards
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminController::class, 'dashboard'])->name('dashboard');

    // Product Management
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{product}/toggle-active', [ProductController::class, 'toggleActive'])->name('products.toggle-active');

    // User Management
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/impersonate', [ImpersonationController::class, 'start'])->name('users.impersonate');
    Route::put('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');

    // Dealer Management
    Route::get('/dealers', [\App\Http\Controllers\Admin\DealerController::class, 'index'])->name('dealers.index');
    Route::get('/dealers/{dealer}', [\App\Http\Controllers\Admin\DealerController::class, 'show'])->name('dealers.show');
    Route::post('/dealers/{dealer}/approve', [\App\Http\Controllers\Admin\DealerController::class, 'approve'])->name('dealers.approve');
    Route::post('/dealers/{dealer}/suspend', [\App\Http\Controllers\Admin\DealerController::class, 'suspend'])->name('dealers.suspend');

    // Event Management
    Route::get('/events', [\App\Http\Controllers\Admin\EventController::class, 'index'])->name('events.index');
    Route::get('/events/{event}', [\App\Http\Controllers\Admin\EventController::class, 'show'])->name('events.show');
    Route::put('/events/{event}/package', [\App\Http\Controllers\Admin\EventController::class, 'updatePackage'])->name('events.updatePackage');
    Route::put('/events/{event}/status', [\App\Http\Controllers\Admin\EventController::class, 'updateStatus'])->name('events.updateStatus');
    Route::delete('/events/{event}', [\App\Http\Controllers\Admin\EventController::class, 'destroy'])->name('events.destroy');

    // Flower Product Management
    Route::resource('flowers', \App\Http\Controllers\Admin\FlowerProductController::class);

    // Gift Template Management
    Route::resource('gifts', \App\Http\Controllers\Admin\GiftTemplateController::class);

    // Flower Order Management
    Route::get('/flower-orders', [\App\Http\Controllers\Admin\FlowerOrderController::class, 'index'])->name('flower-orders.index');
    Route::get('/flower-orders/{id}', [\App\Http\Controllers\Admin\FlowerOrderController::class, 'show'])->name('flower-orders.show');
    Route::post('/flower-orders/{id}/update-status', [\App\Http\Controllers\Admin\FlowerOrderController::class, 'updateStatus'])->name('flower-orders.updateStatus');

    // Payment Management
    Route::get('/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [\App\Http\Controllers\Admin\PaymentController::class, 'show'])->name('payments.show');
    Route::put('/payments/{payment}/status', [\App\Http\Controllers\Admin\PaymentController::class, 'updateStatus'])->name('payments.updateStatus');
    Route::post('/payments/test', [\App\Http\Controllers\Admin\PaymentManagementController::class, 'createTest'])->name('payments.create-test');

    // Partner Application Management
    Route::get('/partner-applications', [\App\Http\Controllers\Admin\PartnerApplicationController::class, 'index'])->name('partner-applications.index');
    Route::get('/partner-applications/{application}', [\App\Http\Controllers\Admin\PartnerApplicationController::class, 'show'])->name('partner-applications.show');
    Route::post('/partner-applications/{application}/approve', [\App\Http\Controllers\Admin\PartnerApplicationController::class, 'approve'])->name('partner-applications.approve');
    Route::post('/partner-applications/{application}/reject', [\App\Http\Controllers\Admin\PartnerApplicationController::class, 'reject'])->name('partner-applications.reject');

    // Lead Management
    Route::get('/leads', [\App\Http\Controllers\Admin\LeadsController::class, 'index'])->name('leads.index');

    // SEO & Landing Page Management
    Route::get('/seo-pages', [SeoPageController::class, 'index'])->name('seo-pages.index');
    Route::put('/seo-pages/{seoPage}', [SeoPageController::class, 'update'])->name('seo-pages.update');

    // Settings
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::put('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
});


Route::middleware(['auth', 'role:dealer'])->prefix('dealer')->name('dealer.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Dealer\DealerController::class, 'dashboard'])->name('dashboard');
    Route::get('/sales', [\App\Http\Controllers\Dealer\DealerController::class, 'sales'])->name('sales');
    Route::get('/sales/create', [\App\Http\Controllers\Dealer\DealerController::class, 'createSale'])->name('sales.create');
    Route::post('/sales', [\App\Http\Controllers\Dealer\DealerController::class, 'storeSale'])->name('sales.store');
    Route::get('/payouts', [\App\Http\Controllers\Dealer\DealerController::class, 'payouts'])->name('payouts');
    Route::post('/payouts', [\App\Http\Controllers\Dealer\DealerController::class, 'requestPayout'])->name('payouts.store');
    // Invitation creation for customers
    Route::get('/invitations', [\App\Http\Controllers\Dealer\DealerController::class, 'invitations'])->name('invitations');
    Route::get('/invitations/create', [\App\Http\Controllers\Dealer\DealerController::class, 'createInvitation'])->name('invitations.create');
    Route::post('/invitations', [\App\Http\Controllers\Dealer\DealerController::class, 'storeInvitation'])->name('invitations.store');
});



Route::middleware(['auth', 'role:moderator'])->prefix('moderator')->name('moderator.')->group(function () {
    Route::get('/dashboard', function () {
        $events = Auth::user()->events()->with(['photos', 'guests'])->latest()->get();
        $packages = \App\Models\Product::active()->packages()->ordered()->get();
        
        return Inertia::render('Dashboard', [
            'events' => $events,
            'packages' => $packages,
            'userPlan' => Auth::user()->plan_slug,
            'stats' => [
                'total_events' => Auth::user()->events()->count(),
                'total_guests' => Auth::user()->events()->withCount('guests')->get()->sum('guests_count'),
                'confirmed_guests' => Auth::user()->events()->with('guests')->get()->sum(fn($e) => $e->guests->where('status', 'confirmed')->count()),
                'total_photos' => Auth::user()->events()->withCount('photos')->get()->sum('photos_count'),
            ],
        ]);
    })->name('dashboard');
});

Route::get('/davet/{slug}/album', [\App\Modules\Event\Controllers\PhotoController::class, 'publicIndex'])->name('album.public.index');
Route::post('/davet/{slug}/album', [\App\Modules\Event\Controllers\PhotoController::class, 'publicStore'])->name('album.public.store');

Route::get('/davet/{slug}', [\App\Modules\Guest\Controllers\RsvpController::class, 'show'])->name('invitation.show');
Route::post('/davet/{slug}/rsvp', [\App\Modules\Guest\Controllers\RsvpController::class, 'store'])->name('rsvp.store');

Route::middleware('auth')->group(function () {
    Route::post('/impersonation/stop', [ImpersonationController::class, 'stop'])->name('impersonation.stop');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/gifts', [\App\Modules\Gift\Controllers\GiftController::class, 'index'])->name('gifts.index');
    Route::post('/gifts/settings', [\App\Modules\Gift\Controllers\GiftController::class, 'updateSettings'])->name('gifts.updateSettings');
    Route::post('/gifts/items', [\App\Modules\Gift\Controllers\GiftController::class, 'storeRegistryItem'])->name('gifts.storeRegistryItem');
    Route::delete('/gifts/items/{id}', [\App\Modules\Gift\Controllers\GiftController::class, 'destroyRegistryItem'])->name('gifts.destroyRegistryItem');
    
    // Analytics (User Side)
    Route::get('/event/{event}/analytics', [\App\Http\Controllers\AnalyticsController::class, 'show'])
        ->middleware(['feature:analytics'])
        ->name('events.analytics');
});

// Public Gift/Flower Pages (no auth required)
Route::get('/davet/{slug}/cicek-gonder', [\App\Modules\Gift\Controllers\GiftController::class, 'showFlowerPage'])->name('gifts.public.flower.page');
Route::get('/davet/{slug}/hediye', [\App\Modules\Gift\Controllers\GiftController::class, 'showGiftPage'])->name('gifts.public.gift.page');

// Flower Cart & Checkout
Route::post('/davet/{slug}/cicek/sepete-ekle', [\App\Http\Controllers\FlowerCartController::class, 'addToCart'])->name('flower.cart.add');
Route::get('/davet/{slug}/cicek/sepet', [\App\Http\Controllers\FlowerCartController::class, 'viewCart'])->name('flower.cart.view');
Route::post('/davet/{slug}/cicek/sepet-guncelle', [\App\Http\Controllers\FlowerCartController::class, 'updateCart'])->name('flower.cart.update');
Route::get('/davet/{slug}/cicek/odeme', [\App\Http\Controllers\FlowerCartController::class, 'checkout'])->name('flower.checkout');
Route::post('/davet/{slug}/cicek/siparis-ver', [\App\Http\Controllers\FlowerCartController::class, 'placeOrder'])->name('flower.order.place');
Route::get('/davet/{slug}/cicek/odeme-yap', [\App\Http\Controllers\FlowerCartController::class, 'showPayment'])->name('flower.payment');
Route::post('/davet/{slug}/cicek/odeme-yap', [\App\Http\Controllers\FlowerCartController::class, 'processPayment']);
Route::get('/davet/{slug}/cicek/siparis/{orderNumber}', [\App\Http\Controllers\FlowerCartController::class, 'orderSuccess'])->name('flower.order.success');

Route::post('/davet/{slug}/flower', [\App\Modules\Gift\Controllers\GiftController::class, 'storeFlowerOrder'])->name('gifts.public.flower');


    // Package Upgrade\n    Route::get('/upgrade', [\App\Http\Controllers\UpgradeController::class, 'show'])->name('upgrade');\n    Route::post('/upgrade', [\App\Http\Controllers\UpgradeController::class, 'process'])->name('upgrade.process');
Route::middleware('auth')->group(function () {

    // Invitation Builder Routes
    // Invitation Builder Routes
    Route::prefix('builder')->name('builder.')->controller(\App\Http\Controllers\InvitationBuilderController::class)->group(function () {
        Route::get('/{event}', 'index')->name('index');
        
        // New Studio Route
        Route::get('/{event}/studio', 'studio')->name('studio');
        Route::patch('/{event}/design', 'patchDesign')->name('patch-design');

        // Legacy/Wizard Steps (Keeping for now for compatibility or initial wizard)
        Route::get('/{event}/themes', 'showThemes')->name('themes');
        Route::post('/{event}/themes', 'saveTheme');
        Route::get('/{event}/colors', 'showColors')->name('colors');
        Route::post('/{event}/colors', 'saveColors');
        Route::get('/{event}/components', 'showComponents')->name('components');
        Route::post('/{event}/components', 'saveComponents');
        Route::get('/{event}/media', 'showMedia')->name('media');
        Route::post('/{event}/media', 'saveMedia');
        Route::get('/{event}/preview', 'preview')->name('preview');
        Route::post('/{event}/finalize', 'finalize')->name('finalize');
        Route::delete('/{event}/gallery-image', 'deleteGalleryImage')->name('delete-gallery-image');
    });
});

require __DIR__.'/auth.php';

// Dynamic SEO-managed landing pages (kept last to avoid conflicts)
Route::get('/{seoSlug}', [LandingController::class, 'seoPage'])
    ->where('seoSlug', '[a-z0-9\\-]+')
    ->name('seo.page');
