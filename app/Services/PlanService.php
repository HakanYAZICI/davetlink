<?php

namespace App\Services;

use App\Models\PlanFeature;
use App\Models\User;

class PlanService
{
    /**
     * Available features and their defaults
     */
    public const FEATURES = [
        'rsvp',
        'guest_list',
        'photo_upload',
        'flower_module',
        'gift_module',
        'gallery',
        'analytics',
        'subdomain',
        'custom_domain',
        'custom_design',
        'priority_support',
        'vip_support',
    ];

    /**
     * Check if user can access a feature
     */
    public function canAccess(User $user, string $feature): bool
    {
        $planSlug = $user->plan_slug ?? 'temel';
        return PlanFeature::isEnabled($planSlug, $feature);
    }

    /**
     * Get feature configuration for user
     */
    public function getFeatureConfig(User $user, string $feature): ?array
    {
        $planSlug = $user->plan_slug ?? 'temel';
        return PlanFeature::getConfig($planSlug, $feature);
    }

    /**
     * Get all plan limits for user
     */
    public function getPlanLimits(User $user): array
    {
        $planSlug = $user->plan_slug ?? 'temel';
        
        return [
            'max_events' => $this->getLimit($planSlug, 'max_events'),
            'max_photos' => $this->getLimit($planSlug, 'max_photos'),
            'max_guests' => $this->getLimit($planSlug, 'max_guests'),
        ];
    }

    /**
     * Get a specific limit from config
     */
    protected function getLimit(string $planSlug, string $limitKey): ?int
    {
        $config = PlanFeature::getConfig($planSlug, $limitKey);
        return $config['limit'] ?? null;
    }

    /**
     * Check if user has reached event limit
     */
    public function canCreateEvent(User $user): bool
    {
        $planSlug = $user->plan_slug ?? 'temel';
        
        // Premium and custom design have unlimited events (within couple)
        if (in_array($planSlug, ['premium', 'ozel-tasarim'])) {
            return true;
        }
        
        // Temel: max 1 event
        $maxEvents = $this->getLimit($planSlug, 'max_events') ?? 1;
        $currentEvents = $user->events()->count();
        
        return $currentEvents < $maxEvents;
    }

    /**
     * Get plan display name
     */
    public function getPlanName(string $planSlug): string
    {
        $names = [
            'temel' => 'Temel',
            'premium' => 'Premium',
            'ozel-tasarim' => 'Özel Tasarım',
        ];
        
        return $names[$planSlug] ?? 'Temel';
    }

    /**
     * Get all features for a plan
     */
    public function getAllFeatures(string $planSlug): array
    {
        return PlanFeature::where('plan_slug', $planSlug)
            ->where('enabled', true)
            ->pluck('feature_key')
            ->toArray();
    }
}
