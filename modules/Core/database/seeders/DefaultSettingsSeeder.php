<?php

namespace Modules\Core\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Core\App\Models\Setting;

class DefaultSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['group' => 'general', 'key' => 'general.site_name', 'value' => 'VibeCMS', 'type' => 'text'],
            ['group' => 'general', 'key' => 'general.tagline', 'value' => 'Your Company Tagline', 'type' => 'text'],
            ['group' => 'general', 'key' => 'general.logo', 'value' => null, 'type' => 'image'],
            ['group' => 'general', 'key' => 'general.favicon', 'value' => null, 'type' => 'image'],
            ['group' => 'general', 'key' => 'general.footer_text', 'value' => '© ' . date('Y') . ' VibeCMS. All rights reserved.', 'type' => 'text'],

            // Contact
            ['group' => 'contact', 'key' => 'contact.email', 'value' => 'info@example.com', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'contact.phone', 'value' => '+62 812 3456 7890', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'contact.whatsapp', 'value' => '6281234567890', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'contact.address', 'value' => 'Jl. Contoh No. 123, Jakarta, Indonesia', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'contact.google_maps_embed', 'value' => null, 'type' => 'text'],

            // Social Media
            ['group' => 'social', 'key' => 'social.facebook', 'value' => null, 'type' => 'text'],
            ['group' => 'social', 'key' => 'social.instagram', 'value' => null, 'type' => 'text'],
            ['group' => 'social', 'key' => 'social.twitter', 'value' => null, 'type' => 'text'],
            ['group' => 'social', 'key' => 'social.linkedin', 'value' => null, 'type' => 'text'],
            ['group' => 'social', 'key' => 'social.youtube', 'value' => null, 'type' => 'text'],
            ['group' => 'social', 'key' => 'social.tiktok', 'value' => null, 'type' => 'text'],

            // SEO Defaults
            ['group' => 'seo', 'key' => 'seo.meta_title', 'value' => 'VibeCMS - Company Profile', 'type' => 'text'],
            ['group' => 'seo', 'key' => 'seo.meta_description', 'value' => 'Professional company profile website', 'type' => 'text'],
            ['group' => 'seo', 'key' => 'seo.google_analytics_id', 'value' => null, 'type' => 'text'],

            // Maintenance
            ['group' => 'general', 'key' => 'general.maintenance_mode', 'value' => false, 'type' => 'boolean'],
            ['group' => 'general', 'key' => 'general.maintenance_message', 'value' => 'Website sedang dalam pemeliharaan. Silakan kembali beberapa saat lagi.', 'type' => 'text'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting,
            );
        }
    }
}
