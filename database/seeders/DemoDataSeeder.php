<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Event\Models\Event;
use App\Modules\Billing\Models\Payment;
use App\Modules\Guest\Models\Guest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Demo verileri oluşturuluyor...');

        // Create demo users
        $demoUsers = [
            ['name' => 'Ahmet Yılmaz', 'email' => 'ahmet@example.com'],
            ['name' => 'Mehmet Kaya', 'email' => 'mehmet@example.com'],
            ['name' => 'Ayşe Demir', 'email' => 'ayse@example.com'],
            ['name' => 'Fatma Çelik', 'email' => 'fatma@example.com'],
            ['name' => 'Ali Öztürk', 'email' => 'ali@example.com'],
            ['name' => 'Zeynep Yıldız', 'email' => 'zeynep@example.com'],
            ['name' => 'Mustafa Aydın', 'email' => 'mustafa@example.com'],
            ['name' => 'Elif Şahin', 'email' => 'elif@example.com'],
        ];

        $users = [];
        foreach ($demoUsers as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
            $user->assignRole('user');
            $users[] = $user;
        }

        $this->command->info(count($users) . ' demo kullanıcı oluşturuldu.');

        // Create demo dealers
        $demoDealers = [
            ['name' => 'ABC Organizasyon', 'email' => 'abc@organizasyon.com'],
            ['name' => 'Düğün Sarayı', 'email' => 'info@dugunsarayi.com'],
            ['name' => 'Mutlu Anlar', 'email' => 'info@mutluanlar.com'],
            ['name' => 'Parti Evi', 'email' => 'info@partievi.com'],
        ];

        $dealers = [];
        foreach ($demoDealers as $dealerData) {
            $dealer = User::firstOrCreate(
                ['email' => $dealerData['email']],
                [
                    'name' => $dealerData['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );
            $dealer->assignRole('dealer');
            $dealers[] = $dealer;
        }

        $this->command->info(count($dealers) . ' demo bayi oluşturuldu.');

        // Create demo events
        $eventTypes = ['dugun', 'nisan', 'dogum_gunu', 'sunnet'];
        $eventTitles = [
            'dugun' => ['Ali & Zeynep Düğünü', 'Mehmet & Fatma Düğünü', 'Ahmet & Ayşe Düğünü'],
            'nisan' => ['Emre & Seda Nişanı', 'Can & Deniz Nişanı'],
            'dogum_gunu' => ['Ece\'nin 30. Yaş Günü', 'Mert\'in Doğum Günü Partisi', 'Yaren\'in Sürpriz Partisi'],
            'sunnet' => ['Efe\'nin Sünnet Düğünü', 'Kaan\'ın Sünnet Töreni'],
        ];

        $events = [];
        foreach ($users as $index => $user) {
            $type = $eventTypes[array_rand($eventTypes)];
            $titles = $eventTitles[$type];
            $title = $titles[array_rand($titles)];

            $event = Event::firstOrCreate(
                ['user_id' => $user->id, 'title' => $title],
                [
                    'slug' => Str::slug($title . '-' . Str::random(5)),
                    'type' => $type,
                    'date' => now()->addDays(rand(10, 90)),
                    'time' => sprintf('%02d:00', rand(14, 20)),
                    'location' => [
                        'venue' => 'Grand Otel Balo Salonu',
                        'address' => 'Atatürk Caddesi No: 123',
                        'city' => 'İstanbul',
                    ],
                    'status' => rand(0, 1) ? 'published' : 'draft',
                ]
            );
            $events[] = $event;

            // Add demo guests to this event
            $guestNames = ['Hakan Yazıcı', 'Merve Aktaş', 'Burak Tekin', 'Selin Korkmaz', 'Emre Güneş', 'Deniz Yalçın'];
            foreach (array_slice($guestNames, 0, rand(2, 6)) as $guestName) {
                Guest::firstOrCreate(
                    ['event_id' => $event->id, 'name' => $guestName],
                    [
                        'phone' => '5' . rand(100000000, 999999999),
                        'plus_one' => rand(0, 3),
                        'status' => ['pending', 'attending', 'not_attending'][rand(0, 2)],
                    ]
                );
            }
        }

        $this->command->info(count($events) . ' demo davetiye oluşturuldu.');

        // Create demo payments
        $packages = ['Basic', 'Premium', 'VIP'];
        $amounts = [149, 299, 599];
        $providers = ['paytr', 'iyzico', 'manual'];
        $statuses = ['paid', 'paid', 'paid', 'pending', 'failed']; // More paid than others

        foreach ($users as $user) {
            // Not all users have payments
            if (rand(0, 1)) {
                $packageIndex = rand(0, 2);
                Payment::firstOrCreate(
                    ['user_id' => $user->id, 'provider_reference' => 'PAY-' . strtoupper(Str::random(10))],
                    [
                        'amount' => $amounts[$packageIndex],
                        'currency' => 'TRY',
                        'status' => $statuses[array_rand($statuses)],
                        'provider' => $providers[array_rand($providers)],
                        'created_at' => now()->subDays(rand(1, 30)),
                    ]
                );
            }
        }

        // Add some extra payments for variety
        for ($i = 0; $i < 5; $i++) {
            $user = $users[array_rand($users)];
            $packageIndex = rand(0, 2);
            Payment::create([
                'user_id' => $user->id,
                'amount' => $amounts[$packageIndex],
                'currency' => 'TRY',
                'status' => $statuses[array_rand($statuses)],
                'provider' => $providers[array_rand($providers)],
                'provider_reference' => 'PAY-' . strtoupper(Str::random(10)),
                'created_at' => now()->subDays(rand(1, 60)),
            ]);
        }

        $this->command->info('Demo ödemeler oluşturuldu.');
        $this->command->info('✅ Demo verileri başarıyla yüklendi!');
    }
}
