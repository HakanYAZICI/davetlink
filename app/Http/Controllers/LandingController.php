<?php

namespace App\Http\Controllers;

use App\Models\InvitationDesign;
use App\Models\SeoPage;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;

class LandingController extends Controller
{
    /**
     * Redirect to canonical slug when it changed.
     */
    private function redirectIfSlugChanged(?SeoPage $seoPage)
    {
        if (!$seoPage || !$seoPage->slug) {
            return null;
        }

        $currentPath = trim(request()->path(), '/');
        $targetPath = trim($seoPage->slug, '/');

        if ($targetPath && $currentPath !== $targetPath) {
            return redirect()->to('/' . $targetPath, 301);
        }

        return null;
    }

    /**
     * Render an Inertia page with SEO data attached.
     */
    private function renderWithSeo(string $key, string $component, array $props = [], ?SeoPage $seoPage = null, ?string $fallbackTitle = null, ?string $fallbackDescription = null)
    {
        $defaults = SeoPage::defaults()[$key] ?? [];

        if (!Schema::hasTable('seo_pages')) {
            $seo = [
                'slug' => null,
                'key' => $key,
                'seo_title' => $fallbackTitle ?? $defaults['seo_title'] ?? null,
                'seo_description' => $fallbackDescription ?? $defaults['seo_description'] ?? null,
                'seo_keywords' => $defaults['seo_keywords'] ?? null,
            ];

            return Inertia::render($component, array_merge($props, [
                'seo' => $seo,
            ]));
        }

        $seoPage ??= SeoPage::forKey($key);

        if ($redirect = $this->redirectIfSlugChanged($seoPage)) {
            return $redirect;
        }

        $seo = [
            'slug' => $seoPage->slug,
            'key' => $seoPage->key,
            'seo_title' => $seoPage->seo_title ?: ($fallbackTitle ?? $defaults['seo_title'] ?? null),
            'seo_description' => $seoPage->seo_description ?: ($fallbackDescription ?? $defaults['seo_description'] ?? null),
            'seo_keywords' => $seoPage->seo_keywords ?: ($defaults['seo_keywords'] ?? null),
        ];

        return Inertia::render($component, array_merge($props, [
            'seo' => $seo,
        ]));
    }

    public function index()
    {
        $packages = \App\Models\Product::active()->packages()->where('price', '>', 0)->ordered()->get();

        return Inertia::render('Home', [
            'canLogin' => \Illuminate\Support\Facades\Route::has('login'),
            'canRegister' => \Illuminate\Support\Facades\Route::has('register'),
            'packages' => $packages,
        ]);
    }

    public function wedding(?SeoPage $seoPage = null)
    {
        // Get wedding/engagement themes
        $themes = \App\Models\Theme::whereHas('category', function($q) {
            $q->whereIn('slug', ['romantic', 'elegant', 'modern', 'bold', 'whimsical']);
        })
        ->with('category')
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->limit(6)
        ->get();

        return $this->renderWithSeo('landing.wedding', 'Landing/Wedding', [
            'type' => 'dugun',
            'title' => 'Eşsiz Düğün Davetiyeleri',
            'themes' => $themes,
        ], $seoPage);
    }

    public function engagement(?SeoPage $seoPage = null)
    {
        // Get wedding/engagement themes
        $themes = \App\Models\Theme::whereHas('category', function($q) {
            $q->whereIn('slug', ['romantic', 'elegant', 'modern', 'bold', 'whimsical']);
        })
        ->with('category')
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->limit(6)
        ->get();

        return $this->renderWithSeo('landing.engagement', 'Landing/Engagement', [
            'type' => 'nisan',
            'title' => 'En Özel Nişan Davetiyeleri',
            'themes' => $themes,
        ], $seoPage);
    }

    public function birthday(?SeoPage $seoPage = null)
    {
        return $this->renderWithSeo('landing.birthday', 'Landing/Birthday', [
            'type' => 'dogum-gunu',
            'title' => 'Eğlenceli Doğum Günü Davetiyeleri',
        ], $seoPage);
    }

    public function circumcision(?SeoPage $seoPage = null)
    {
        return $this->renderWithSeo('landing.circumcision', 'Landing/Circumcision', [
            'type' => 'sunnet',
            'title' => 'Modern Sünnet Düğünü Davetiyeleri',
        ], $seoPage);
    }

    public function henna(?SeoPage $seoPage = null)
    {
        // Get henna themes (party category)
        $themes = \App\Models\Theme::whereHas('category', function($q) {
            $q->where('slug', 'party');
        })
        ->with('category')
        ->where('is_active', true)
        ->where('slug', 'like', 'henna-%')
        ->orderBy('sort_order')
        ->get();

        return $this->renderWithSeo('landing.henna', 'Landing/Henna', [
            'type' => 'kina',
            'title' => 'Geleneksel ve Modern Kına Gecesi Davetiyeleri',
            'themes' => $themes,
        ], $seoPage);
    }

    public function bachelor(?SeoPage $seoPage = null)
    {
        // Get bachelor themes (party category)
        $themes = \App\Models\Theme::whereHas('category', function($q) {
            $q->where('slug', 'party');
        })
        ->with('category')
        ->where('is_active', true)
        ->where('slug', 'like', 'bachelor-%')
        ->orderBy('sort_order')
        ->get();

        return $this->renderWithSeo('landing.bachelor', 'Landing/Bachelor', [
            'type' => 'bekarliga-veda',
            'title' => 'Unutulmaz Bekarlığa Veda Partisi Davetiyeleri',
            'themes' => $themes,
        ], $seoPage);
    }

    public function howItWorks() { return Inertia::render('Public/HowItWorks'); }
    public function features() { return Inertia::render('Public/Features'); }
    public function pricing() { 
        $products = \App\Models\Product::active()->ordered()->get()->groupBy('type');
        return Inertia::render('Public/Pricing', [
            'packages' => $products->get('package', collect()),
            'addons' => $products->get('addon', collect()),
        ]);
    }
    public function faq() { return Inertia::render('Public/FAQ'); }
    public function about() { return Inertia::render('Public/About'); }
    public function contact() { return Inertia::render('Public/Contact'); }
    public function privacy() { return Inertia::render('Public/Privacy'); }
    public function terms() { return Inertia::render('Public/Terms'); }
    public function refund() { return Inertia::render('Public/Refund'); }

    // Sample invitation pages
    public function sampleWedding() { return Inertia::render('Public/Samples/Wedding'); }
    public function sampleEngagement() { return Inertia::render('Public/Samples/Engagement'); }
    public function sampleBirthday() { return Inertia::render('Public/Samples/Birthday'); }
    public function sampleCircumcision() { return Inertia::render('Public/Samples/Circumcision'); }
    
    // Liquid Glass themed sample invitation (Apple 2025 Design Language)
    public function sampleLiquidGlass() 
    {
        // Create a sample event object for the Liquid Glass invitation demo
        $sampleEvent = (object) [
            'title' => 'Ayşe & Mehmet',
            'slug' => 'ayse-mehmet-dugun',
            'type' => 'dugun',
            'plan_slug' => 'premium',
            'date' => now()->addMonths(3)->format('Y-m-d'),
            'time' => '18:00:00',
            'photo' => null,
            'special_message' => 'Hayatımızın en özel gününde sizleri aramızda görmekten mutluluk duyarız. Sevgiyle başlayan bu yolculukta bize eşlik etmenizi diliyoruz.',
            'location' => (object) [
                'name' => 'Çırağan Palace Kempinski',
                'address' => 'Çırağan Cad. No:32, Beşiktaş, İstanbul',
            ],
            'program' => [
                (object) ['time' => '18:00', 'title' => 'Karşılama', 'description' => 'Kokteyl & Hoş geldiniz'],
                (object) ['time' => '19:00', 'title' => 'Nikah Töreni', 'description' => 'Resmi nikah merasimi'],
                (object) ['time' => '20:00', 'title' => 'Yemek', 'description' => 'Düğün yemeği'],
                (object) ['time' => '22:00', 'title' => 'Düğün Eğlencesi', 'description' => 'Dans & müzik'],
            ],
            'guests' => [],
            'gift_settings' => null,
            'gift_items' => [],
        ];

        return Inertia::render('Invitation/ShowLiquidGlass', [
            'event' => $sampleEvent,
        ]);
    }

    // Additional themed sample invitations
    private function createSampleEvent($title = 'Ayşe & Mehmet', $type = 'dugun', $plan = null, array $componentOverrides = [])
    {
        $plans = ['temel', 'premium', 'ozel-tasarim'];
        $plan = $plan ?? $plans[array_rand($plans)];

        $components = InvitationDesign::$defaultComponents;
        if ($plan === 'temel') {
            $components['gift_section'] = false;
            $components['flower_order'] = false;
        }
        $components = array_merge($components, $componentOverrides);

        return (object) [
            'title' => $title,
            'slug' => 'ornek-davetiye',
            'type' => $type,
            'date' => now()->addMonths(3)->format('Y-m-d'),
            'time' => '18:00:00',
            'photo' => null,
            'special_message' => 'Hayatımızın en özel gününde sizleri aramızda görmekten mutluluk duyarız.',
            'location' => (object) [
                'name' => 'The Ritz-Carlton İstanbul',
                'address' => 'Suzer Plaza, Elmadag, Şişli, İstanbul',
            ],
            'plan_slug' => $plan,
            'program' => [],
            'guests' => [],
            'gift_settings' => (object) [
                'iban' => 'TR00 0000 0000 0000 0000 0000 00',
                'bank_name' => 'Demo Bankası',
                'account_holder' => $title,
            ],
            'gift_items' => [],
            'design' => new InvitationDesign([
                'components' => $components,
            ]),
        ];
    }

    public function sampleWatercolor()
    {
        return Inertia::render('Invitation/ShowWatercolor', [
            'event' => $this->createSampleEvent('Elif & Burak', 'dugun', 'premium'),
        ]);
    }

    public function sampleDarkLuxury()
    {
        return Inertia::render('Invitation/ShowDarkLuxury', [
            'event' => $this->createSampleEvent('Selin & Kaan', 'dugun', 'premium'),
        ]);
    }

    public function sampleArtDeco()
    {
        return Inertia::render('Invitation/ShowArtDeco', [
            'event' => $this->createSampleEvent('Zeynep & Ali', 'dugun', 'premium'),
        ]);
    }

    public function sampleBoho()
    {
        return Inertia::render('Invitation/ShowBoho', [
            'event' => $this->createSampleEvent('Merve & Emre', 'dugun', 'premium'),
        ]);
    }

    public function sampleMinimalist()
    {
        return Inertia::render('Invitation/ShowMinimalist', [
            'event' => $this->createSampleEvent('Deniz & Can', 'dugun', 'temel', [
                'gift_section' => false,
                'flower_order' => false,
            ]),
        ]);
    }

    public function sampleSimple()
    {
        return Inertia::render('Invitation/ShowSimple', [
            'event' => $this->createSampleEvent('Yağmur & Arda', 'dugun', 'temel', [
                'gift_section' => false,
                'flower_order' => false,
            ]),
            'attributionText' => 'Bu davetiye davetlink.tr kullanılarak ücretsiz oluşturulmuştur.',
        ]);
    }

    public function sampleNeon()
    {
        return Inertia::render('Invitation/ShowNeon', [
            'event' => $this->createSampleEvent('Ece & Mert', 'dugun', 'premium'),
        ]);
    }

    public function sampleOriental()
    {
        return Inertia::render('Invitation/ShowOriental', [
            'event' => $this->createSampleEvent('Fatma & Ahmet', 'dugun', 'premium'),
        ]);
    }

    public function sampleFairytale()
    {
        return Inertia::render('Invitation/ShowFairytale', [
            'event' => $this->createSampleEvent('Beren & Tolga', 'dugun', 'ozel-tasarim'),
        ]);
    }

    // New professional templates
    public function sampleClassicPalace()
    {
        return Inertia::render('Invitation/ShowClassicPalace', [
            'event' => $this->createSampleEvent('Defne & Yusuf', 'dugun', 'premium'),
        ]);
    }

    public function sampleSoftFloral()
    {
        return Inertia::render('Invitation/ShowSoftFloral', [
            'event' => $this->createSampleEvent('Nehir & Berat', 'dugun', 'premium'),
        ]);
    }

    public function sampleBokehLight()
    {
        return Inertia::render('Invitation/ShowBokehLight', [
            'event' => $this->createSampleEvent('Asya & Kerem', 'dugun', 'premium'),
        ]);
    }

    public function sampleElegantCream()
    {
        return Inertia::render('Invitation/ShowElegantCream', [
            'event' => $this->createSampleEvent('Lara & Ege', 'dugun', 'premium'),
        ]);
    }

    public function sampleRomantic()
    {
        return Inertia::render('Invitation/ShowRomantic', [
            'event' => $this->createSampleEvent('Derin & Atlas', 'dugun', 'premium'),
        ]);
    }

    // Henna & Bachelorette Party Templates
    public function sampleHennaSimple()
    {
        return Inertia::render('Invitation/ShowHennaSimple', [
            'event' => $this->createSampleEvent('Aylin', 'kina', 'temel', [
                'gift_section' => false,
                'flower_order' => false,
            ]),
            'attributionText' => 'Bu davetiye davetlink.tr kullanılarak ücretsiz oluşturulmuştur.',
        ]);
    }

    public function sampleHennaTurkish()
    {
        return Inertia::render('Invitation/ShowHennaTurkish', [
            'event' => $this->createSampleEvent('Zeynep', 'kina', 'premium'),
        ]);
    }

    public function sampleHennaModern()
    {
        return Inertia::render('Invitation/ShowHennaModern', [
            'event' => $this->createSampleEvent('İpek', 'kina', 'premium'),
        ]);
    }

    public function sampleHennaGlam()
    {
        return Inertia::render('Invitation/ShowHennaGlam', [
            'event' => $this->createSampleEvent('Elif', 'kina', 'premium'),
        ]);
    }

    public function sampleHennaBohemian()
    {
        return Inertia::render('Invitation/ShowHennaBohemian', [
            'event' => $this->createSampleEvent('Selin', 'kina', 'premium'),
        ]);
    }

    public function sampleHennaElegant()
    {
        return Inertia::render('Invitation/ShowHennaElegant', [
            'event' => $this->createSampleEvent('Nehir', 'kina', 'premium'),
        ]);
    }

    public function sampleBachelorChic()
    {
        return Inertia::render('Invitation/ShowBachelorChic', [
            'event' => $this->createSampleEvent('Ayşe', 'bekarliga-veda', 'premium'),
        ]);
    }

    public function sampleBachelorNeon()
    {
        return Inertia::render('Invitation/ShowBachelorNeon', [
            'event' => $this->createSampleEvent('Duygu', 'bekarliga-veda', 'premium'),
        ]);
    }

    public function sampleBachelorGold()
    {
        return Inertia::render('Invitation/ShowBachelorGold', [
            'event' => $this->createSampleEvent('Melis', 'bekarliga-veda', 'premium'),
        ]);
    }

    public function sampleBachelorTropical()
    {
        return Inertia::render('Invitation/ShowBachelorTropical', [
            'event' => $this->createSampleEvent('Defne', 'bekarliga-veda', 'premium'),
        ]);
    }

    public function sampleBachelorPink()
    {
        return Inertia::render('Invitation/ShowBachelorPink', [
            'event' => $this->createSampleEvent('Ceren', 'bekarliga-veda', 'premium'),
        ]);
    }

    public function sampleBachelorVintage()
    {
        return Inertia::render('Invitation/ShowBachelorVintage', [
            'event' => $this->createSampleEvent('Ece', 'bekarliga-veda', 'premium'),
        ]);
    }

    // NEW: Dynamic theme sample using database themes
    public function sampleTheme($slug)
    {
        $theme = \App\Models\Theme::where('slug', $slug)->where('is_active', true)->first();
        
        if (!$theme) {
            abort(404, 'Tema bulunamadı');
        }

        $sampleEvent = $this->createSampleEvent('Ayşe & Mehmet');

        // Create a mock design with this theme
        $design = new \App\Models\InvitationDesign([
            'theme_id' => $theme->id,
            'enabled_sections' => [
                'hero' => true,
                'countdown' => true,
                'location' => true,
                'message' => true,
                'rsvp' => true,
                'share' => true,
            ],
            'components' => [
                'gift_section' => true,
                'flower_order' => true,
            ],
        ]);

        return Inertia::render('Invitation/ShowTheme', [
            'event' => $sampleEvent,
            'design' => $design,
            'theme' => $theme,
            'cssVariables' => $design->getCssVariableString(),
        ]);
    }

    // Designs gallery page
    public function designs(?SeoPage $seoPage = null)
    {
        $categories = \App\Models\ThemeCategory::with(['themes' => function($q) {
            $q->active()->orderBy('sort_order');
        }])->orderBy('sort_order')->get();

        return $this->renderWithSeo('designs.list', 'Public/Designs', [
            'categories' => $categories,
        ], $seoPage);
    }

    // Wedding & Engagement designs page
    public function weddingEngagementDesigns(?SeoPage $seoPage = null)
    {
        return $this->renderWithSeo('designs.wedding_engagement', 'Public/WeddingEngagementDesigns', [], $seoPage);
    }

    // Henna & Bachelorette party designs page
    public function partyDesigns(?SeoPage $seoPage = null)
    {
        return $this->renderWithSeo('designs.party', 'Public/PartyDesigns', [], $seoPage);
    }

    /**
     * Resolve landing and design pages by dynamic slug.
     */
    public function seoPage(string $slug)
    {
        if (!Schema::hasTable('seo_pages')) {
            abort(404);
        }

        $page = SeoPage::where('slug', $slug)->first();

        if (!$page) {
            abort(404);
        }

        return match ($page->key) {
            'landing.wedding' => $this->wedding($page),
            'landing.engagement' => $this->engagement($page),
            'landing.birthday' => $this->birthday($page),
            'landing.circumcision' => $this->circumcision($page),
            'landing.henna' => $this->henna($page),
            'landing.bachelor' => $this->bachelor($page),
            'designs.list' => $this->designs($page),
            'designs.wedding_engagement' => $this->weddingEngagementDesigns($page),
            'designs.party' => $this->partyDesigns($page),
            default => abort(404),
        };
    }
}
