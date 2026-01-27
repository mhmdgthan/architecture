<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General Settings
            ['key' => 'site_name', 'value' => 'Architecture Studio', 'type' => 'text', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'Creating Beautiful Spaces', 'type' => 'text', 'group' => 'general'],
            ['key' => 'site_description', 'value' => 'We are a professional architecture studio specializing in residential and commercial design.', 'type' => 'textarea', 'group' => 'general'],
            ['key' => 'site_logo', 'value' => '', 'type' => 'image', 'group' => 'general'],
            
            // Contact Settings
            ['key' => 'contact_email', 'value' => 'info@architecturestudio.com', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_phone', 'value' => '+62 123 456 789', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact_address', 'value' => 'Jl. Sudirman No. 123, Jakarta, Indonesia', 'type' => 'textarea', 'group' => 'contact'],
            
            // Social Media
            ['key' => 'social_facebook', 'value' => '', 'type' => 'text', 'group' => 'social'],
            ['key' => 'social_instagram', 'value' => '', 'type' => 'text', 'group' => 'social'],
            ['key' => 'social_linkedin', 'value' => '', 'type' => 'text', 'group' => 'social'],
            ['key' => 'social_twitter', 'value' => '', 'type' => 'text', 'group' => 'social'],
            
            // Homepage Settings
            ['key' => 'hero_title', 'value' => 'Designing Your Dream Space', 'type' => 'text', 'group' => 'homepage'],
            ['key' => 'hero_subtitle', 'value' => 'Professional architecture and interior design services', 'type' => 'text', 'group' => 'homepage'],
            ['key' => 'hero_image', 'value' => '', 'type' => 'image', 'group' => 'homepage'],
        ];

        foreach ($settings as $setting) {
            DB::table('about_hero')->insert(array_merge($setting, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
