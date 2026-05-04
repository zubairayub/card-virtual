<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'CardVirtual', 'group' => 'general', 'type' => 'text'],
            ['key' => 'site_tagline', 'value' => 'Design beautiful cards in minutes', 'group' => 'general', 'type' => 'text'],
            ['key' => 'site_email', 'value' => 'hello@cardvirtual.com', 'group' => 'general', 'type' => 'text'],
            ['key' => 'site_phone', 'value' => '+1 (555) 010-2026', 'group' => 'general', 'type' => 'text'],
            ['key' => 'site_address', 'value' => '123 Creative Ave, Design District', 'group' => 'general', 'type' => 'textarea'],
            ['key' => 'currency', 'value' => 'USD', 'group' => 'payment', 'type' => 'text'],
            ['key' => 'currency_symbol', 'value' => '$', 'group' => 'payment', 'type' => 'text'],
            ['key' => 'tax_percentage', 'value' => '0', 'group' => 'payment', 'type' => 'number'],
            ['key' => 'social_facebook', 'value' => 'https://facebook.com', 'group' => 'social', 'type' => 'text'],
            ['key' => 'social_instagram', 'value' => 'https://instagram.com', 'group' => 'social', 'type' => 'text'],
            ['key' => 'social_twitter', 'value' => 'https://twitter.com', 'group' => 'social', 'type' => 'text'],
            ['key' => 'social_pinterest', 'value' => 'https://pinterest.com', 'group' => 'social', 'type' => 'text'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
