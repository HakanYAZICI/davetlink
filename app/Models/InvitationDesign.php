<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Modules\Event\Models\Event;

class InvitationDesign extends Model
{
    protected $guarded = [];

    protected $casts = [
        'components' => 'array',
        'gallery_images' => 'array',
        'enabled_sections' => 'array',
    ];

    /**
     * Default components configuration
     */
    public static $defaultComponents = [
        'countdown' => true,
        'location_map' => true,
        'rsvp_form' => true,
        'gift_section' => true,
        'flower_order' => true,
        'photo_gallery' => false,
        'background_music' => false,
        'share_buttons' => true,
        'add_to_calendar' => true,
        'special_message' => true,
    ];

    /**
     * Default sections for new theme system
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
     * New theme relationship
     */
    public function themeModel()
    {
        return $this->belongsTo(Theme::class, 'theme_id');
    }

    /**
     * Available themes
     */
    public static $themes = [
        'modern' => [
            'name' => 'Modern',
            'description' => 'Temiz çizgiler ve minimalist tasarım',
            'icon' => '✨',
            'preview' => '/images/themes/modern.jpg',
        ],
        'classic' => [
            'name' => 'Klasik',
            'description' => 'Zarif ve geleneksel tasarım',
            'icon' => '🏛️',
            'preview' => '/images/themes/classic.jpg',
        ],
        'minimal' => [
            'name' => 'Minimalist',
            'description' => 'Sade ve şık tasarım',
            'icon' => '◻️',
            'preview' => '/images/themes/minimal.jpg',
        ],
        'romantic' => [
            'name' => 'Romantik',
            'description' => 'Yumuşak renkler ve çiçek motifleri',
            'icon' => '🌸',
            'preview' => '/images/themes/romantic.jpg',
        ],
        'elegant' => [
            'name' => 'Elegant',
            'description' => 'Lüks ve sofistike tasarım',
            'icon' => '💎',
            'preview' => '/images/themes/elegant.jpg',
        ],
        'bohemian' => [
            'name' => 'Bohemian',
            'description' => 'Doğal ve özgür ruhlu tasarım',
            'icon' => '🌿',
            'preview' => '/images/themes/bohemian.jpg',
        ],
    ];

    /**
     * Available color palettes
     */
    public static $colorPalettes = [
        'rose' => [
            'name' => 'Gül',
            'primary' => '#f43f5e',
            'secondary' => '#ec4899',
            'background' => '#fdf2f8',
        ],
        'gold' => [
            'name' => 'Altın',
            'primary' => '#d97706',
            'secondary' => '#f59e0b',
            'background' => '#fffbeb',
        ],
        'sage' => [
            'name' => 'Adaçayı',
            'primary' => '#059669',
            'secondary' => '#10b981',
            'background' => '#ecfdf5',
        ],
        'navy' => [
            'name' => 'Lacivert',
            'primary' => '#1e40af',
            'secondary' => '#3b82f6',
            'background' => '#eff6ff',
        ],
        'lavender' => [
            'name' => 'Lavanta',
            'primary' => '#7c3aed',
            'secondary' => '#a78bfa',
            'background' => '#f5f3ff',
        ],
        'burgundy' => [
            'name' => 'Bordo',
            'primary' => '#881337',
            'secondary' => '#be123c',
            'background' => '#fff1f2',
        ],
    ];

    /**
     * Available fonts
     */
    public static $fonts = [
        'Inter' => 'Modern ve Okunabilir',
        'Playfair Display' => 'Klasik ve Zarif',
        'Dancing Script' => 'El Yazısı Stili',
        'Montserrat' => 'Temiz ve Profesyonel',
        'Cormorant Garamond' => 'Şık Serif',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get components with defaults merged
     */
    public function getActiveComponents(): array
    {
        return array_merge(self::$defaultComponents, $this->components ?? []);
    }

    /**
     * Check if a component is enabled
     */
    public function hasComponent(string $component): bool
    {
        $components = $this->getActiveComponents();
        return $components[$component] ?? false;
    }

    /**
     * Get active sections with defaults merged
     */
    public function getActiveSections(): array
    {
        return array_merge(self::$defaultSections, $this->enabled_sections ?? []);
    }

    /**
     * Check if a section is enabled
     */
    public function hasSection(string $section): bool
    {
        $sections = $this->getActiveSections();
        return $sections[$section] ?? false;
    }

    /**
     * Get CSS variables for styling (uses theme + user overrides)
     */
    public function getCssVariables(): array
    {
        $theme = $this->themeModel;
        
        // If no theme, use defaults
        if (!$theme) {
            return [
                '--primary-color' => $this->user_primary_color ?? $this->primary_color ?? '#f43f5e',
                '--secondary-color' => $this->user_secondary_color ?? $this->secondary_color ?? '#ec4899',
                '--accent-color' => $this->user_accent_color ?? '#fbbf24',
                '--background-color' => $this->background_color ?? '#fdf2f8',
                '--text-color' => '#1f2937',
                '--text-muted' => '#6b7280',
            ];
        }

        // Use theme with user overrides
        return $theme->getCssVariables([
            'primary' => $this->user_primary_color,
            'secondary' => $this->user_secondary_color,
            'accent' => $this->user_accent_color,
        ]);
    }

    /**
     * Get CSS variable string for inline style
     */
    public function getCssVariableString(): string
    {
        $vars = $this->getCssVariables();
        return implode('; ', array_map(fn($k, $v) => "$k: $v", array_keys($vars), $vars));
    }
}
