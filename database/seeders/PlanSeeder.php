<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Modules\Billing\Models\Plan::firstOrCreate(
            ['slug' => 'premium-event'],
            [
                'name' => 'Premium Etkinlik',
                'price' => 299.90,
                'interval' => 'one_time',
                'features' => [
                    'Reklamsız Davetiye',
                    'Özel Alan Adı (domain.com)',
                    'Sınırsız Davetli',
                    'LCV Takibi ve Raporlama',
                    'SMS Gönderimi (100 Adet)',
                    'WhatsApp Entegrasyonu'
                ]
            ]
        );

        \App\Modules\Billing\Models\Plan::firstOrCreate(
            ['slug' => 'album-archive-1-year'],
            [
                'name' => '1 Yıl Albüm Arşivi',
                'price' => 199.90,
                'interval' => 'one_time',
                'features' => ['1 Yıl Boyunca Fotoğraflarınız Saklanır', 'İndirilebilir Full Albüm']
            ]
        );

        \App\Modules\Billing\Models\Plan::firstOrCreate(
            ['slug' => 'album-archive-5-years'],
            [
                'name' => '5 Yıl Albüm Arşivi',
                'price' => 499.90,
                'interval' => 'one_time',
                'features' => ['5 Yıl Boyunca Fotoğraflarınız Saklanır', 'İndirilebilir Full Albüm']
            ]
        );

        \App\Modules\Billing\Models\Plan::firstOrCreate(
            ['slug' => 'album-archive-10-years'],
            [
                'name' => '10 Yıl Albüm Arşivi',
                'price' => 799.90,
                'interval' => 'one_time',
                'features' => ['10 Yıl Boyunca Fotoğraflarınız Saklanır', 'İndirilebilir Full Albüm']
            ]
        );
    }
}
