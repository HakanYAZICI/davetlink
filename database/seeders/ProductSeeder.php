<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing products - Removed to avoid FK constraint issues
        // Product::truncate();

        // Clear existing addons as they are now merged into packages
        Product::where('type', 'addon')->delete();

        // Main Packages (3-tier system)
        $packages = [
            [
                'slug' => 'temel',
                'name' => 'Temel',
                'description' => 'Başlangıç için ideal',
                'icon' => '🌱',
                'type' => 'package',
                'price' => 149,
                'dealer_commission_rate' => 10,
                'features' => [
                    '1 Etkinlik / 1 Davetiye',
                    'Mevcut Temalar',
                    'Fotoğraf Yükleme',
                    'RSVP (Sınırsız)',
                    'Misafir Listesi',
                    'Çiçek Modülü',
                    'Standart Destek',
                ],
                'sort_order' => 1,
            ],
            [
                'slug' => 'premium',
                'name' => 'Premium',
                'description' => 'En popüler seçim',
                'icon' => '💎',
                'type' => 'package',
                'price' => 299,
                'is_popular' => true,
                'dealer_commission_rate' => 15,
                'features' => [
                    'Aynı Çift İçin Sınırsız Davetiye',
                    'Tüm Temalar + Varyasyonlar',
                    'Fotoğraf Yükleme',
                    'RSVP (Sınırsız)',
                    'Misafir Listesi',
                    'Özel Subdomain',
                    'Çiçek Modülü',
                    'Hediye Modülü',
                    'Sayfa İçi Analitik',
                    'Öncelikli Destek',
                ],
                'sort_order' => 2,
            ],
            [
                'slug' => 'ozel-tasarim',
                'name' => 'Özel Tasarım',
                'description' => 'Tam özelleştirme',
                'icon' => '👑',
                'type' => 'package',
                'price' => 599,
                'dealer_commission_rate' => 20,
                'features' => [
                    'Sınırsız Davetiye',
                    'Tamamen Özel Tasarım',
                    'Fotoğraf Yükleme',
                    'Galeri (Çoklu Albüm)',
                    'RSVP (Sınırsız)',
                    'Misafir Listesi',
                    'Özel Subdomain',
                    'Özel Domain (.com/.tr)',
                    'Çiçek Modülü',
                    'Hediye Modülü',
                    'Sayfa İçi Analitik',
                    'VIP Destek + Tasarım Danışmanlığı',
                ],
                'sort_order' => 3,
            ],
        ];

        // Clear existing domains as they are now merged into packages
        Product::where('type', 'domain')->delete();

        // Insert or update all products
        foreach ($packages as $product) {
            Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}
