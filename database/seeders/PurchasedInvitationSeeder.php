<?php

namespace Database\Seeders;

use App\Models\InvitationDesign;
use App\Models\Product;
use App\Models\Theme;
use App\Models\User;
use App\Modules\Billing\Models\Payment;
use App\Modules\Event\Models\Event;
use App\Modules\Guest\Models\Guest;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class PurchasedInvitationSeeder extends Seeder
{
    public function run(): void
    {
        $packages = Product::packages()->active()->get();

        if ($packages->isEmpty()) {
            $this->command?->warn('Önce paket ürünlerini seed edin (ProductSeeder).');
            return;
        }

        $themes = Theme::active()->get();
        $hasUserRole = class_exists(Role::class) && Role::where('name', 'user')->exists();

        $eventTitles = [
            'dugun' => ['Elif & Mert Düğünü', 'Asya & Kerem Düğünü', 'Selin & Deniz Düğünü', 'Gizem & Efe Düğünü'],
            'nisan' => ['Derya & Burak Nişanı', 'Ceren & Alp Nişanı', 'Zeynep & Can Nişanı', 'Melis & Arda Nişanı'],
            'dogum-gunu' => ['Ece 30 Yaşında', 'Mira\'nın Doğum Günü', 'Mert\'in Sürpriz Partisi', 'Aslan 5 Yaşında'],
            'sunnet' => ['Efe\'nin Sünnet Düğünü', 'Kaan\'ın Sünnet Töreni', 'Yusuf\'un Sünnet Daveti', 'Mete\'nin Sünnet Kutlaması'],
        ];

        $locations = [
            ['name' => 'Moonlight Davet', 'address' => 'Kadıköy, İstanbul'],
            ['name' => 'Ada Garden', 'address' => 'Adalar, İstanbul'],
            ['name' => 'Gölbaşı Kır Bahçesi', 'address' => 'Gölbaşı, Ankara'],
            ['name' => 'Hilton Garden Inn', 'address' => 'Bornova, İzmir'],
            ['name' => 'Panorama Teras', 'address' => 'Kartal, İstanbul'],
        ];

        $banks = ['Ziraat Bankası', 'Garanti BBVA', 'Yapı Kredi', 'İş Bankası', 'Akbank'];
        $providers = ['paytr', 'iyzico', 'bank_transfer'];
        $paymentStatuses = ['paid', 'paid', 'paid', 'paid', 'pending'];
        $guestNames = [
            'Hakan Yazıcı', 'Merve Aktaş', 'Burak Tekin', 'Selin Korkmaz', 'Emre Güneş',
            'Deniz Yalçın', 'Ece Erdem', 'Berk Kaya', 'Seda Kılıç', 'Ayaz Demir', 'Elif Şahin',
        ];

        $totalEvents = 0;

        foreach ($packages as $package) {
            $invitationCount = rand(4, 7);

            for ($i = 0; $i < $invitationCount; $i++) {
                $type = array_rand($eventTitles);
                $title = $eventTitles[$type][array_rand($eventTitles[$type])];
                $date = Carbon::now()->addDays(rand(10, 140));
                $time = sprintf('%02d:%02d', rand(14, 21), rand(0, 1) ? 0 : 30);

                $email = Str::slug($title) . '-' . $package->slug . '-' . rand(100, 999) . '@demo.davetlink.tr';
                $user = User::firstOrNew(['email' => $email]);

                if (!$user->exists) {
                    $user->name = $title . ' Sahibi';
                    $user->phone = '5' . rand(100000000, 999999999);
                    $user->password = Hash::make('password');
                }

                $user->plan_slug = $package->slug;

                if (!$user->email_verified_at) {
                    $user->email_verified_at = now();
                }

                $user->save();

                if ($hasUserRole && !$user->hasRole('user')) {
                    $user->assignRole('user');
                }

                $paymentStatus = $package->price > 0 ? $paymentStatuses[array_rand($paymentStatuses)] : 'paid';

                if ($package->price > 0) {
                    Payment::create([
                        'user_id' => $user->id,
                        'amount' => $package->price,
                        'currency' => 'TRY',
                        'status' => $paymentStatus,
                        'provider' => $providers[array_rand($providers)],
                        'provider_reference' => 'PAY-' . strtoupper(Str::random(8)),
                        'created_at' => Carbon::now()->subDays(rand(1, 20)),
                    ]);
                }

                $slug = Str::slug($title) . '-' . Str::lower(Str::random(6));
                $location = $locations[array_rand($locations)];
                $status = $paymentStatus === 'paid' ? 'published' : 'pending_payment';

                $enableGift = $package->slug !== 'temel';
                $enableGallery = $package->slug !== 'temel';
                $enableMusic = $package->slug === 'ozel-tasarim';

                $event = Event::create([
                    'user_id' => $user->id,
                    'title' => $title,
                    'slug' => $slug,
                    'type' => $type,
                    'date' => $date->toDateString(),
                    'time' => $time,
                    'location' => array_merge($location, ['url' => 'https://goo.gl/maps/' . Str::random(8)]),
                    'status' => $status,
                    'album_expires_at' => $date->copy()->addDays(60),
                    'gift_settings' => $enableGift ? [
                        'iban' => 'TR' . rand(10, 99) . ' ' . rand(1000, 9999) . ' ' . rand(1000, 9999) . ' ' . rand(1000, 9999) . ' ' . rand(1000, 9999),
                        'bank_name' => $banks[array_rand($banks)],
                        'account_holder' => $title . ' Ailesi',
                    ] : null,
                    'is_free' => $package->price <= 0,
                    'subdomain' => $package->slug !== 'temel' ? Str::slug($title) . '-' . Str::lower(Str::random(4)) : null,
                    'custom_domain' => $package->slug === 'ozel-tasarim' ? Str::slug($title) . rand(100, 999) . '.com.tr' : null,
                    'domain_verified' => $package->slug === 'ozel-tasarim',
                ]);

                if ($themes->isNotEmpty()) {
                    $availableThemes = $package->slug === 'temel'
                        ? $themes->where('is_premium', false)
                        : $themes;

                    $theme = $availableThemes->isNotEmpty() ? $availableThemes->random() : null;

                    if ($theme) {
                        $components = InvitationDesign::$defaultComponents;
                        $sections = InvitationDesign::$defaultSections;

                        $components['gift_section'] = $enableGift;
                        $components['photo_gallery'] = $enableGallery;
                        $components['background_music'] = $enableMusic;
                        $sections['gift'] = $enableGift;
                        $sections['gallery'] = $enableGallery;

                        InvitationDesign::create([
                            'event_id' => $event->id,
                            'theme_id' => $theme->id,
                            'components' => $components,
                            'enabled_sections' => $sections,
                        ]);
                    }
                }

                $selectedGuests = collect($guestNames)->shuffle()->take(rand(4, 9));

                foreach ($selectedGuests as $guestName) {
                    Guest::create([
                        'event_id' => $event->id,
                        'name' => $guestName,
                        'phone' => '5' . rand(100000000, 999999999),
                        'status' => ['attending', 'not_attending', 'maybe'][rand(0, 2)],
                        'plus_one' => rand(0, 2),
                    ]);
                }

                $totalEvents++;
            }
        }

        $this->command?->info($totalEvents . ' paketli davetiye üretildi.');
    }
}
