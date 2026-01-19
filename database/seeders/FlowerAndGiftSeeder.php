<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\Gift\Models\FlowerProduct;
use App\Modules\Gift\Models\GiftTemplate;

class FlowerAndGiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Flower Products (Premium)
        $flowers = [
            [
                'code' => 'buket',
                'name' => 'Buket Çiçek',
                'description' => 'Zarif bir gül buketi ile dileklerinizi iletin',
                'image' => '/images/flowers/buket.jpg',
                'price' => 299.00,
                'sort_order' => 1,
            ],
            [
                'code' => 'sepet',
                'name' => 'Çiçek Sepeti',
                'description' => 'Rengarenk mevsim çiçeklerinden oluşan sepet',
                'image' => '/images/flowers/sepet.jpg',
                'price' => 449.00,
                'sort_order' => 2,
            ],
            [
                'code' => 'celenk',
                'name' => 'Çiçek Çelengi',
                'description' => 'Gösterişli ve etkileyici çiçek çelengi',
                'image' => '/images/flowers/celenk.jpg',
                'price' => 599.00,
                'sort_order' => 3,
            ],
        ];

        foreach ($flowers as $flower) {
            FlowerProduct::firstOrCreate(['code' => $flower['code']], $flower);
        }

        // Gift Templates (Home & Kitchen)
        $gifts = [
            // Kitchen
            [
                'category' => 'kitchen',
                'name' => 'Blender Seti',
                'description' => 'Profesyonel mutfak blenderı',
                'image' => '/images/gifts/blender.jpg',
                'suggested_price' => 1500.00,
                'sort_order' => 1,
            ],
            [
                'category' => 'kitchen',
                'name' => 'Tencere Takımı',
                'description' => 'Çelik tencere ve tava seti',
                'image' => '/images/gifts/tencere.jpg',
                'suggested_price' => 3000.00,
                'sort_order' => 2,
            ],
            // Home
            [
                'category' => 'home',
                'name' => 'Yatak Örtüsü Seti',
                'description' => 'Lüks pamuk nevresim takımı',
                'image' => '/images/gifts/yatak.jpg',
                'suggested_price' => 2000.00,
                'sort_order' => 3,
            ],
            [
                'category' => 'home',
                'name' => 'Havlu Seti',
                'description' => 'Premium pamuk havlu seti',
                'image' => '/images/gifts/havlu.jpg',
                'suggested_price' => 800.00,
                'sort_order' => 4,
            ],
            // Decoration
            [
                'category' => 'decoration',
                'name' => 'Dekoratif Obje',
                'description' => 'Modern ev dekorasyon aksesuar',
                'image' => '/images/gifts/dekor.jpg',
                'suggested_price' => 500.00,
                'sort_order' => 5,
            ],
        ];

        foreach ($gifts as $gift) {
            GiftTemplate::firstOrCreate(
                ['name' => $gift['name'], 'category' => $gift['category']], 
                $gift
            );
        }

        $this->command->info('Seeded ' . count($flowers) . ' flower products and ' . count($gifts) . ' gift templates.');
    }
}
