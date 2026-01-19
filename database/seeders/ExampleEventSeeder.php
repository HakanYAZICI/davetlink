<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Modules\Event\Models\Event;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class ExampleEventSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure demo user exists
        $user = User::firstOrCreate(
            ['email' => 'demo@davetlink.tr'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password'),
            ]
        );

        $events = [
            [
                'title' => 'Aslı & Kerem Düğün',
                'slug' => 'ornek-dugun-davetiyesi',
                'type' => 'dugun',
                'date' => Carbon::now()->addMonths(2),
                'time' => '19:00',
                'location' => [
                    'name' => 'Grand Pera Hotel',
                    'address' => 'Tepebaşı, İstanbul',
                    'url' => 'https://goo.gl/maps/example'
                ],
                'status' => 'published'
            ],
            [
                'title' => 'Zeynep & Murat Nişan',
                'slug' => 'ornek-nisan-davetiyesi',
                'type' => 'nisan',
                'date' => Carbon::now()->addMonths(1),
                'time' => '20:00',
                'location' => [
                    'name' => 'Divan Fenerbahçe',
                    'address' => 'Kadıköy, İstanbul',
                    'url' => 'https://goo.gl/maps/example2'
                ],
                'status' => 'published'
            ],
            [
                'title' => 'Ali\'nin Sünnet Düğünü',
                'slug' => 'ornek-sunnet-davetiyesi',
                'type' => 'sunnet',
                'date' => Carbon::now()->addMonths(3),
                'time' => '13:00',
                'location' => [
                    'name' => 'Emirgan Korusu',
                    'address' => 'Sarıyer, İstanbul',
                    'url' => 'https://goo.gl/maps/example3'
                ],
                'status' => 'published'
            ],
            [
                'title' => 'Ayşe 3 Yaşında',
                'slug' => 'ornek-dogum-gunu-davetiyesi',
                'type' => 'dogum-gunu',
                'date' => Carbon::now()->addWeeks(2),
                'time' => '15:00',
                'location' => [
                    'name' => 'Trump Towers Eğlence Merkezi',
                    'address' => 'Mecidiyeköy, İstanbul',
                    'url' => 'https://goo.gl/maps/example4'
                ],
                'status' => 'published'
            ],
        ];

        foreach ($events as $eventData) {
            Event::updateOrCreate(
                ['slug' => $eventData['slug']],
                array_merge($eventData, ['user_id' => $user->id])
            );
        }
    }
}
