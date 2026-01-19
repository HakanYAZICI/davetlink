<?php

namespace App\Modules\Guest\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\Services\AnalyticsService;
use App\Services\OgImageService;

class RsvpController extends Controller
{
    protected AnalyticsService $analyticsService;
    protected OgImageService $ogImageService;

    public function __construct(AnalyticsService $analyticsService, OgImageService $ogImageService)
    {
        $this->analyticsService = $analyticsService;
        $this->ogImageService = $ogImageService;
    }

    public function show(Request $request, $slug)
    {
        $event = \App\Modules\Event\Models\Event::where('slug', $slug)
            ->with(['dealer', 'user', 'design.themeModel', 'giftItems'])
            ->firstOrFail();

        // Check if event is published
        if ($event->status === 'pending_payment') {
             // Allow owner to view? Maybe not for now.
             abort(404);
        }
        
        // Log visit securely
        $this->analyticsService->logVisit($event, $request);
        
        // Generate OG image if not exists
        $ogImageUrl = $this->ogImageService->generateForEvent($event);
        
        // Load flower products and gift templates for premium features
        $flowerProducts = \App\Modules\Gift\Models\FlowerProduct::active()->ordered()->get();
        $giftTemplates = \App\Modules\Gift\Models\GiftTemplate::active()->ordered()->get()->groupBy('category');
        
        // Add attribution data
        $attributionText = $event->getAttributionText();
        
        // Prepare OG meta data with dynamic title
        $pageTitle = $this->getPageTitle($event);
        $ogMeta = [
            'title' => $pageTitle,
            'description' => $this->getEventDescription($event),
            'image' => $ogImageUrl,
            'url' => url('/davet/' . $event->slug),
        ];
        
        // Determine which view to render based on theme
        $view = 'Invitation/Show'; // Default fallback
        $cssVariables = '';
        
        if ($event->design && $event->design->themeModel) {
            $slug = $event->design->themeModel->slug;
            // Map theme slugs to their Vue component names
            $viewMap = [
                // Wedding/Engagement themes
                'simple' => 'Invitation/ShowSimple',
                'soft-floral' => 'Invitation/ShowSoftFloral',
                'watercolor' => 'Invitation/ShowWatercolor',
                'classic-palace' => 'Invitation/ShowClassicPalace',
                'art-deco' => 'Invitation/ShowArtDeco',
                'elegant-cream' => 'Invitation/ShowElegantCream',
                'romantic' => 'Invitation/ShowRomantic',
                'minimalist' => 'Invitation/ShowMinimalist',
                'liquid-glass' => 'Invitation/ShowLiquidGlass',
                'bokeh-light' => 'Invitation/ShowBokehLight',
                'neon' => 'Invitation/ShowNeon',
                'dark-luxury' => 'Invitation/ShowDarkLuxury',
                'oriental' => 'Invitation/ShowOriental',
                'boho' => 'Invitation/ShowBoho',
                'fairytale' => 'Invitation/ShowFairytale',
                // Henna themes
                'henna-simple' => 'Invitation/ShowHennaSimple',
                'henna-turkish' => 'Invitation/ShowHennaTurkish',
                'henna-modern' => 'Invitation/ShowHennaModern',
                'henna-glam' => 'Invitation/ShowHennaGlam',
                'henna-bohemian' => 'Invitation/ShowHennaBohemian',
                'henna-elegant' => 'Invitation/ShowHennaElegant',
                // Bachelor party themes
                'bachelor-chic' => 'Invitation/ShowBachelorChic',
                'bachelor-neon' => 'Invitation/ShowBachelorNeon',
                'bachelor-gold' => 'Invitation/ShowBachelorGold',
                'bachelor-tropical' => 'Invitation/ShowBachelorTropical',
                'bachelor-pink' => 'Invitation/ShowBachelorPink',
                'bachelor-vintage' => 'Invitation/ShowBachelorVintage',
            ];
            
            if (isset($viewMap[$slug])) {
                $view = $viewMap[$slug];
            } else {
                // FALLBACK: Use Generic Theme Viewer for new dynamic themes
                $view = 'Invitation/ShowTheme';
                $cssVariables = $event->design->getCssVariableString();
            }
        }
        
        return \Inertia\Inertia::render($view, [
            'event' => $event,
            'design' => $event->design,
            'theme' => $event->design?->themeModel,
            'cssVariables' => $cssVariables,
            'flowerProducts' => $flowerProducts,
            'giftTemplates' => $giftTemplates,
            'attributionText' => $attributionText,
            'ogMeta' => $ogMeta,
            'pageTitle' => $pageTitle,
        ]);
    }

    /**
     * Get dynamic page title based on event name and type
     */
    protected function getPageTitle($event): string
    {
        $typeLabel = match($event->type) {
            'dugun' => 'Düğün Davetiyesi',
            'nisan' => 'Nişan Davetiyesi',
            'kina' => 'Kına Gecesi Davetiyesi',
            'bekarliga-veda' => 'Bekarlığa Veda Davetiyesi',
            'dogum-gunu' => 'Doğum Günü Davetiyesi',
            'sunnet' => 'Sünnet Düğünü Davetiyesi',
            default => 'Davetiye',
        };
        
        return"{$event->title} - {$typeLabel}";
    }

    /**
     * Get event description for OG meta
     */
    protected function getEventDescription($event): string
    {
        $typeLabels = [
            'dugun' => 'Düğün',
            'nisan' => 'Nişan',
            'sunnet' => 'Sünnet',
            'dogum_gunu' => 'Doğum Günü',
            'kina' => 'Kına Gecesi',
            'bekarliga_veda' => 'Bekarlığa Veda',
        ];

        $typeLabel = $typeLabels[$event->type] ?? 'Etkinlik';
        $date = (new \DateTime($event->date))->format('d.m.Y');
        
        return "{$typeLabel} Davetiyesi - {$date}";
    }


    public function store(Request $request, $slug)
    {
        $event = \App\Modules\Event\Models\Event::where('slug', $slug)->firstOrFail();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20', // Added phone validation
            'email' => 'nullable|email|max:255', // Added email validation
            'status' => 'required|in:attending,not_attending,maybe',
            'plus_one' => 'integer|min:0|max:10',
            'notes' => 'nullable|string'
        ]);

        $guest = $event->guests()->create([
            'name' => $validated['name'],
            'phone' => $validated['phone'], // Assuming stored format is clean
            'email' => $validated['email'],
            'plus_one' => $validated['plus_one'],
            'status' => $validated['status'],
            'notes' => $validated['notes'],
        ]);

        // Trigger Notification
        $event->user->notify(new \App\Modules\Notification\Notifications\NewRsvp($guest, $event));

        return redirect()->back()->with('success', 'Katılım durumunuz kaydedildi.');
    }
}
