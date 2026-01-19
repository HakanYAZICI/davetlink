<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanFeature extends Model
{
    protected $fillable = [
        'plan_slug',
        'feature_key',
        'enabled',
        'config',
    ];

    protected $casts = [
        'enabled' => 'boolean',
        'config' => 'array',
    ];

    /**
     * Get feature for a plan
     */
    public static function getFeature(string $planSlug, string $featureKey): ?self
    {
        return static::where('plan_slug', $planSlug)
            ->where('feature_key', $featureKey)
            ->first();
    }

    /**
     * Check if feature is enabled for a plan
     */
    public static function isEnabled(string $planSlug, string $featureKey): bool
    {
        $feature = static::getFeature($planSlug, $featureKey);
        return $feature ? $feature->enabled : false;
    }

    /**
     * Get feature config
     */
    public static function getConfig(string $planSlug, string $featureKey): ?array
    {
        $feature = static::getFeature($planSlug, $featureKey);
        return $feature ? $feature->config : null;
    }
}
