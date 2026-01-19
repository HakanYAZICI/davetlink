<?php

namespace App\Http\Middleware;

use App\Models\SeoPage;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $planSlug = $user?->plan_slug ?? 'temel';
        $impersonatorId = $request->session()->get('impersonator_id');
        $impersonator = $impersonatorId ? User::find($impersonatorId) : null;
        
        // Feature availability matrix
        $planFeatures = [
            'temel' => ['rsvp', 'guest_list', 'photo_upload', 'flower_module'],
            'premium' => ['rsvp', 'guest_list', 'photo_upload', 'flower_module', 'gift_module', 'analytics', 'subdomain'],
            'ozel-tasarim' => ['rsvp', 'guest_list', 'photo_upload', 'flower_module', 'gift_module', 'analytics', 'subdomain', 'custom_domain', 'gallery', 'custom_design'],
        ];

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user,
                'roles' => $user ? $user->getRoleNames() : [],
                'impersonating' => (bool) $impersonatorId,
                'impersonator' => $impersonator ? [
                    'id' => $impersonator->id,
                    'name' => $impersonator->name,
                ] : null,
            ],
            'userPlan' => $planSlug,
            'userFeatures' => $planFeatures[$planSlug] ?? $planFeatures['temel'],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
                'paytr_response' => fn () => $request->session()->get('paytr_response'),
                'payment_id' => fn () => $request->session()->get('payment_id'),
                'paytr_token' => fn () => $request->session()->get('paytr_token'),
                'paytr_error' => fn () => $request->session()->get('paytr_error'),
            ],
            'seoPages' => fn () => SeoPage::mapForFrontend(),
        ];
    }
}
