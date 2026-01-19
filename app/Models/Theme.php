<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Theme extends Model
{
    protected $guarded = [];

    protected $casts = [
        'default_colors' => 'array',
        'layout_config' => 'array',
        'is_premium' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Default sections configuration
     */
    public static $defaultSections = [
        'hero' => true,
        'countdown' => true,
        'photo' => true,
        'location' => true,
        'message' => true,
        'rsvp' => true,
        'gift' => false,
        'gallery' => false,
        'share' => true,
    ];

    /**
     * Category this theme belongs to
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ThemeCategory::class, 'category_id');
    }

    /**
     * Designs using this theme
     */
    public function designs(): HasMany
    {
        return $this->hasMany(InvitationDesign::class);
    }

    /**
     * Get color with fallback to default
     */
    public function getColor(string $key, ?string $override = null): string
    {
        if ($override) {
            return $override;
        }
        return $this->default_colors[$key] ?? '#f43f5e';
    }

    /**
     * Get CSS variables for this theme
     */
    public function getCssVariables(?array $overrides = []): array
    {
        $colors = $this->default_colors ?? [];
        
        return [
            '--primary-color' => $overrides['primary'] ?? $colors['primary'] ?? '#f43f5e',
            '--secondary-color' => $overrides['secondary'] ?? $colors['secondary'] ?? '#ec4899',
            '--accent-color' => $overrides['accent'] ?? $colors['accent'] ?? '#fbbf24',
            '--background-color' => $overrides['background'] ?? $colors['background'] ?? '#fdf2f8',
            '--text-color' => $colors['text'] ?? '#1f2937',
            '--text-muted' => $colors['text_muted'] ?? '#6b7280',
        ];
    }

    /**
     * Scope to active themes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to free themes
     */
    public function scopeFree($query)
    {
        return $query->where('is_premium', false);
    }
}
