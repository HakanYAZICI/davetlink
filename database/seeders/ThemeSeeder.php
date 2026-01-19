<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Theme;
use App\Models\ThemeCategory;

class ThemeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Categories
        $categories = [
            ['slug' => 'botanical', 'name' => 'Botanical', 'icon' => '🌿', 'sort_order' => 1],
            ['slug' => 'elegant', 'name' => 'Elegant', 'icon' => '✨', 'sort_order' => 2],
            ['slug' => 'modern', 'name' => 'Modern', 'icon' => '🎨', 'sort_order' => 3],
            ['slug' => 'rustic', 'name' => 'Rustic', 'icon' => '🌾', 'sort_order' => 4],
            ['slug' => 'whimsical', 'name' => 'Whimsical', 'icon' => '💫', 'sort_order' => 5],
            ['slug' => 'bold', 'name' => 'Bold', 'icon' => '🖤', 'sort_order' => 6],
            ['slug' => 'cultural', 'name' => 'Cultural', 'icon' => '🕌', 'sort_order' => 7],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $category = ThemeCategory::firstOrCreate(['slug' => $cat['slug']], $cat);
            $categoryMap[$cat['slug']] = $category->id;
        }

        // Themes converted from existing templates
        $themes = [
            // Botanical Category
            [
                'category' => 'botanical',
                'slug' => 'soft-floral',
                'name' => 'Soft Floral',
                'description' => 'Yumuşak pembe tonları ve zarif çiçek motifleri',
                'preview_image' => '/images/themes/soft-floral.jpg',
                'is_premium' => false,
                'default_colors' => [
                    'primary' => '#fb7185',
                    'secondary' => '#f472b6',
                    'accent' => '#fda4af',
                    'background' => '#fff5f5',
                    'text' => '#9f1239',
                    'text_muted' => 'rgba(159, 18, 57, 0.6)',
                ],
            ],
            [
                'category' => 'botanical',
                'slug' => 'watercolor',
                'name' => 'Watercolor',
                'description' => 'Suluboya efektli romantik tasarım',
                'preview_image' => '/images/themes/watercolor.jpg',
                'is_premium' => false,
                'default_colors' => [
                    'primary' => '#ec4899',
                    'secondary' => '#f472b6',
                    'accent' => '#fbcfe8',
                    'background' => '#fdf2f8',
                    'text' => '#9d174d',
                    'text_muted' => 'rgba(157, 23, 77, 0.5)',
                ],
            ],

            // Elegant Category
            [
                'category' => 'elegant',
                'slug' => 'classic-palace',
                'name' => 'Classic Palace',
                'description' => 'Altın detaylı klasik ve gösterişli tasarım',
                'preview_image' => '/images/themes/classic-palace.jpg',
                'is_premium' => true,
                'default_colors' => [
                    'primary' => '#d4af37',
                    'secondary' => '#b8860b',
                    'accent' => '#fef3c7',
                    'background' => '#0f0f23',
                    'text' => '#fef3c7',
                    'text_muted' => 'rgba(254, 243, 199, 0.6)',
                ],
            ],
            [
                'category' => 'elegant',
                'slug' => 'art-deco',
                'name' => 'Art Deco',
                'description' => '1920\'ler tarzı geometrik ve lüks',
                'preview_image' => '/images/themes/art-deco.jpg',
                'is_premium' => true,
                'default_colors' => [
                    'primary' => '#d97706',
                    'secondary' => '#92400e',
                    'accent' => '#fef3c7',
                    'background' => '#fffbeb',
                    'text' => '#78350f',
                    'text_muted' => 'rgba(120, 53, 15, 0.6)',
                ],
            ],
            [
                'category' => 'elegant',
                'slug' => 'elegant-cream',
                'name' => 'Elegant Cream',
                'description' => 'Krem tonları ve zarif tipografi',
                'preview_image' => '/images/themes/elegant-cream.jpg',
                'is_premium' => false,
                'default_colors' => [
                    'primary' => '#78716c',
                    'secondary' => '#a8a29e',
                    'accent' => '#d6d3d1',
                    'background' => '#fafaf9',
                    'text' => '#44403c',
                    'text_muted' => 'rgba(68, 64, 60, 0.6)',
                ],
            ],

            // Modern Category
            [
                'category' => 'modern',
                'slug' => 'minimalist',
                'name' => 'Minimalist',
                'description' => 'Sade ve şık, temiz çizgiler',
                'preview_image' => '/images/themes/minimalist.jpg',
                'is_premium' => false,
                'default_colors' => [
                    'primary' => '#6b7353',
                    'secondary' => '#84896f',
                    'accent' => '#9ca38f',
                    'background' => '#ffffff',
                    'text' => '#3d422e',
                    'text_muted' => 'rgba(61, 66, 46, 0.6)',
                ],
            ],
            [
                'category' => 'modern',
                'slug' => 'liquid-glass',
                'name' => 'Liquid Glass',
                'description' => 'Modern glassmorphism efektleri',
                'preview_image' => '/images/themes/liquid-glass.jpg',
                'is_premium' => true,
                'default_colors' => [
                    'primary' => '#ec4899',
                    'secondary' => '#a855f7',
                    'accent' => '#3b82f6',
                    'background' => '#0f0f23',
                    'text' => '#ffffff',
                    'text_muted' => 'rgba(255, 255, 255, 0.6)',
                ],
            ],

            // Rustic Category
            [
                'category' => 'rustic',
                'slug' => 'boho',
                'name' => 'Boho',
                'description' => 'Doğal ve özgür ruhlu tasarım',
                'preview_image' => '/images/themes/boho.jpg',
                'is_premium' => false,
                'default_colors' => [
                    'primary' => '#92400e',
                    'secondary' => '#d97706',
                    'accent' => '#fed7aa',
                    'background' => '#fef7ed',
                    'text' => '#78350f',
                    'text_muted' => 'rgba(120, 53, 15, 0.6)',
                ],
            ],

            // Whimsical Category
            [
                'category' => 'whimsical',
                'slug' => 'fairytale',
                'name' => 'Fairytale',
                'description' => 'Masalsı ve romantik',
                'preview_image' => '/images/themes/fairytale.jpg',
                'is_premium' => false,
                'default_colors' => [
                    'primary' => '#8b5cf6',
                    'secondary' => '#a78bfa',
                    'accent' => '#c4b5fd',
                    'background' => '#faf5ff',
                    'text' => '#5b21b6',
                    'text_muted' => 'rgba(91, 33, 182, 0.6)',
                ],
            ],
            [
                'category' => 'whimsical',
                'slug' => 'romantic',
                'name' => 'Romantic',
                'description' => 'Klasik romantik düğün teması',
                'preview_image' => '/images/themes/romantic.jpg',
                'is_premium' => false,
                'default_colors' => [
                    'primary' => '#be185d',
                    'secondary' => '#ec4899',
                    'accent' => '#f9a8d4',
                    'background' => '#fdf2f8',
                    'text' => '#831843',
                    'text_muted' => 'rgba(131, 24, 67, 0.6)',
                ],
            ],
            [
                'category' => 'whimsical',
                'slug' => 'bokeh-light',
                'name' => 'Bokeh Light',
                'description' => 'Işık efektli sıcak atmosfer',
                'preview_image' => '/images/themes/bokeh-light.jpg',
                'is_premium' => false,
                'default_colors' => [
                    'primary' => '#fbbf24',
                    'secondary' => '#f59e0b',
                    'accent' => '#fcd34d',
                    'background' => '#1a1a2e',
                    'text' => '#ffffff',
                    'text_muted' => 'rgba(255, 255, 255, 0.6)',
                ],
            ],

            // Bold Category
            [
                'category' => 'bold',
                'slug' => 'neon',
                'name' => 'Neon',
                'description' => 'Cesur neon renkler ve cyberpunk vibe',
                'preview_image' => '/images/themes/neon.jpg',
                'is_premium' => true,
                'default_colors' => [
                    'primary' => '#00ffff',
                    'secondary' => '#ff00ff',
                    'accent' => '#00ff00',
                    'background' => '#0a0a1a',
                    'text' => '#ffffff',
                    'text_muted' => 'rgba(255, 255, 255, 0.5)',
                ],
            ],
            [
                'category' => 'bold',
                'slug' => 'dark-luxury',
                'name' => 'Dark Luxury',
                'description' => 'Koyu ve lüks, premium hissiyat',
                'preview_image' => '/images/themes/dark-luxury.jpg',
                'is_premium' => true,
                'default_colors' => [
                    'primary' => '#d4af37',
                    'secondary' => '#c9a227',
                    'accent' => '#fef3c7',
                    'background' => '#0a0a0a',
                    'text' => '#ffffff',
                    'text_muted' => 'rgba(255, 255, 255, 0.6)',
                ],
            ],

            // Cultural Category
            [
                'category' => 'cultural',
                'slug' => 'oriental',
                'name' => 'Oriental',
                'description' => 'Osmanlı ve Doğu esintileri',
                'preview_image' => '/images/themes/oriental.jpg',
                'is_premium' => true,
                'default_colors' => [
                    'primary' => '#d4af37',
                    'secondary' => '#b8860b',
                    'accent' => '#fef3c7',
                    'background' => '#1a0a0a',
                    'text' => '#fef3c7',
                    'text_muted' => 'rgba(254, 243, 199, 0.6)',
                ],
            ],
        ];

        $sortOrder = 1;
        foreach ($themes as $themeData) {
            Theme::firstOrCreate(
                ['slug' => $themeData['slug']],
                [
                    'category_id' => $categoryMap[$themeData['category']],
                    'name' => $themeData['name'],
                    'description' => $themeData['description'],
                    'preview_image' => $themeData['preview_image'],
                    'default_colors' => $themeData['default_colors'],
                    'is_premium' => $themeData['is_premium'] ?? false,
                    'is_active' => true,
                    'sort_order' => $sortOrder++,
                ]
            );
        }

        $this->command->info('Seeded ' . count($themes) . ' themes in ' . count($categories) . ' categories.');
    }
}
