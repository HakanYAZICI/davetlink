<?php

namespace App\Http\Middleware;

use App\Services\PlanService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckFeatureAccess
{
    protected PlanService $planService;

    public function __construct(PlanService $planService)
    {
        $this->planService = $planService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $feature The feature key to check access for
     */
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Bu özelliğe erişmek için giriş yapmalısınız.');
        }

        if (!$this->planService->canAccess($user, $feature)) {
            $planName = $this->planService->getPlanName($user->plan_slug ?? 'temel');
            
            // For AJAX/Inertia requests, return JSON error
            if ($request->expectsJson() || $request->header('X-Inertia')) {
                return response()->json([
                    'error' => 'feature_locked',
                    'message' => "Bu özellik {$planName} paketinizde mevcut değil.",
                    'feature' => $feature,
                    'upgrade_url' => route('public.pricing'),
                ], 403);
            }

            // For regular requests, redirect with flash message
            return redirect()->route('public.pricing')
                ->with('error', "Bu özellik {$planName} paketinizde mevcut değil. Yükseltme yapın!");
        }

        return $next($request);
    }
}
