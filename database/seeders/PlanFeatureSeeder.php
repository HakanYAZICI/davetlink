<?php

namespace Database\Seeders;

use App\Models\PlanFeature;
use Illuminate\Database\Seeder;

class PlanFeatureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing features
        PlanFeature::truncate();

        $plans = [
            'temel' => [
                'rsvp' => ['enabled' => true, 'config' => ['unlimited' => true]],
                'guest_list' => ['enabled' => true],
                'photo_upload' => ['enabled' => true, 'config' => ['max' => 10]],
                'flower_module' => ['enabled' => true],
                'gift_module' => ['enabled' => false],
                'gallery' => ['enabled' => false],
                'analytics' => ['enabled' => false],
                'subdomain' => ['enabled' => false],
                'custom_domain' => ['enabled' => false],
                'custom_design' => ['enabled' => false],
                'max_events' => ['enabled' => true, 'config' => ['limit' => 1]],
                'max_photos' => ['enabled' => true, 'config' => ['limit' => 10]],
                'max_guests' => ['enabled' => true, 'config' => ['limit' => null]], // Unlimited
                'priority_support' => ['enabled' => false],
                'vip_support' => ['enabled' => false],
            ],
            'premium' => [
                'rsvp' => ['enabled' => true, 'config' => ['unlimited' => true]],
                'guest_list' => ['enabled' => true],
                'photo_upload' => ['enabled' => true, 'config' => ['max' => 100]],
                'flower_module' => ['enabled' => true],
                'gift_module' => ['enabled' => true],
                'gallery' => ['enabled' => false],
                'analytics' => ['enabled' => true],
                'subdomain' => ['enabled' => true],
                'custom_domain' => ['enabled' => false],
                'custom_design' => ['enabled' => false],
                'max_events' => ['enabled' => true, 'config' => ['limit' => null]], // Unlimited (same couple)
                'max_photos' => ['enabled' => true, 'config' => ['limit' => 100]],
                'max_guests' => ['enabled' => true, 'config' => ['limit' => null]], // Unlimited
                'priority_support' => ['enabled' => true],
                'vip_support' => ['enabled' => false],
            ],
            'ozel-tasarim' => [
                'rsvp' => ['enabled' => true, 'config' => ['unlimited' => true]],
                'guest_list' => ['enabled' => true],
                'photo_upload' => ['enabled' => true, 'config' => ['max' => null]], // Unlimited
                'flower_module' => ['enabled' => true],
                'gift_module' => ['enabled' => true],
                'gallery' => ['enabled' => true],
                'analytics' => ['enabled' => true],
                'subdomain' => ['enabled' => true],
                'custom_domain' => ['enabled' => true],
                'custom_design' => ['enabled' => true],
                'max_events' => ['enabled' => true, 'config' => ['limit' => null]], // Unlimited
                'max_photos' => ['enabled' => true, 'config' => ['limit' => null]], // Unlimited
                'max_guests' => ['enabled' => true, 'config' => ['limit' => null]], // Unlimited
                'priority_support' => ['enabled' => true],
                'vip_support' => ['enabled' => true],
            ],
        ];

        foreach ($plans as $planSlug => $features) {
            foreach ($features as $featureKey => $settings) {
                PlanFeature::create([
                    'plan_slug' => $planSlug,
                    'feature_key' => $featureKey,
                    'enabled' => $settings['enabled'],
                    'config' => $settings['config'] ?? null,
                ]);
            }
        }
    }
}
