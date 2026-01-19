<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\Event\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ExampleEventsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create or get demo user
        $demoUser = User::firstOrCreate(
            ['email' => 'demo@davetlink.tr'],
            [
                'name' => 'Demo Kullanıcı',
                'password' => Hash::make('demo123'),
                'email_verified_at' => now(),
            ]
        );

        // Example Wedding Invitation
        Event::updateOrCreate(
            ['slug' => 'ornek-dugun-davetiyesi'],
            [
                'user_id' => $demoUser->id,
                'title' => 'Ayşe & Mehmet',
                'type' => 'dugun',
                'date' => '2026-06-15',
                'time' => '19:00',
                'status' => 'published',
                'location' => [
                    'name' => 'Grand Tarabya Otel',
                    'address' => 'Haydar Aliyev Cad. No:148, Tarabya, İstanbul',
                ],
                'gift_settings' => [
                    'iban' => 'TR33 0001 0000 1234 5678 9012 34',
                    'bank_name' => 'Ziraat Bankası',
                    'account_holder' => 'Ayşe Yılmaz',
                ],
            ]
        );

        // Example Engagement Invitation
        Event::updateOrCreate(
            ['slug' => 'ornek-nisan-davetiyesi'],
            [
                'user_id' => $demoUser->id,
                'title' => 'Zeynep & Ali',
                'type' => 'nisan',
                'date' => '2026-05-20',
                'time' => '18:00',
                'status' => 'published',
                'location' => [
                    'name' => 'Çırağan Palace Kempinski',
                    'address' => 'Çırağan Cad. No:32, Beşiktaş, İstanbul',
                ],
                'gift_settings' => [
                    'iban' => 'TR44 0006 2000 9876 5432 1098 76',
                    'bank_name' => 'Garanti BBVA',
                    'account_holder' => 'Zeynep Demir',
                ],
            ]
        );

        // Example Circumcision Invitation
        Event::updateOrCreate(
            ['slug' => 'ornek-sunnet-davetiyesi'],
            [
                'user_id' => $demoUser->id,
                'title' => 'Yusuf\'un Sünnet Düğünü',
                'type' => 'sunnet',
                'date' => '2026-07-10',
                'time' => '17:00',
                'status' => 'published',
                'location' => [
                    'name' => 'Hilton Garden Inn',
                    'address' => 'Ataşehir Bulvarı No:46, Ataşehir, İstanbul',
                ],
                'gift_settings' => [
                    'iban' => 'TR55 0001 0005 5555 5555 5555 55',
                    'bank_name' => 'İş Bankası',
                    'account_holder' => 'Ahmet Kaya',
                ],
            ]
        );

        // Example Birthday Invitation
        Event::updateOrCreate(
            ['slug' => 'ornek-dogum-gunu-davetiyesi'],
            [
                'user_id' => $demoUser->id,
                'title' => 'Ela\'nın 5. Yaş Günü 🎂',
                'type' => 'dogum-gunu',
                'date' => '2026-08-25',
                'time' => '15:00',
                'status' => 'published',
                'location' => [
                    'name' => 'Eğlence Dünyası Parti Salonu',
                    'address' => 'Bağdat Cad. No:256, Kadıköy, İstanbul',
                ],
                'gift_settings' => [
                    'iban' => 'TR66 0006 4000 0018 1234 1234 12',
                    'bank_name' => 'Yapı Kredi',
                    'account_holder' => 'Selin Aksu',
                ],
            ]
        );

        $this->command->info('✅ Örnek davetiyeler oluşturuldu!');
        $this->command->info('   - /davet/ornek-dugun-davetiyesi');
        $this->command->info('   - /davet/ornek-nisan-davetiyesi');
        $this->command->info('   - /davet/ornek-sunnet-davetiyesi');
        $this->command->info('   - /davet/ornek-dogum-gunu-davetiyesi');
    }
}
