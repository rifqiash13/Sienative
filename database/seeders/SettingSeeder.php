<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'company_name', 'value' => 'PT Sienative Digital Indonesia', 'type' => 'text', 'group' => 'general', 'label' => 'Nama Perusahaan'],
            ['key' => 'company_tagline', 'value' => 'IT Consultant & SaaS ERP Solutions', 'type' => 'text', 'group' => 'general', 'label' => 'Tagline'],
            ['key' => 'company_description', 'value' => 'Konsultan IT & penyedia solusi SaaS ERP terpercaya untuk transformasi digital bisnis Indonesia.', 'type' => 'textarea', 'group' => 'general', 'label' => 'Deskripsi Singkat'],

            // Contact
            ['key' => 'contact_email', 'value' => 'hello@sienative.co.id', 'type' => 'email', 'group' => 'contact', 'label' => 'Email'],
            ['key' => 'contact_phone', 'value' => '+62 812 3456 7890', 'type' => 'tel', 'group' => 'contact', 'label' => 'Telepon'],
            ['key' => 'contact_whatsapp', 'value' => '6281234567890', 'type' => 'tel', 'group' => 'contact', 'label' => 'Nomor WhatsApp (tanpa +)'],
            ['key' => 'contact_address', 'value' => 'Tangerang, Indonesia', 'type' => 'text', 'group' => 'contact', 'label' => 'Alamat'],
            ['key' => 'operating_hours', 'value' => 'Senin - Jumat: 09:00 - 18:00 WIB', 'type' => 'text', 'group' => 'contact', 'label' => 'Jam Operasional'],

            // Social Media
            ['key' => 'social_instagram', 'value' => '', 'type' => 'url', 'group' => 'social', 'label' => 'Instagram URL'],
            ['key' => 'social_linkedin', 'value' => '', 'type' => 'url', 'group' => 'social', 'label' => 'LinkedIn URL'],
            ['key' => 'social_twitter', 'value' => '', 'type' => 'url', 'group' => 'social', 'label' => 'Twitter/X URL'],
            ['key' => 'social_github', 'value' => '', 'type' => 'url', 'group' => 'social', 'label' => 'GitHub URL'],
            ['key' => 'social_youtube', 'value' => '', 'type' => 'url', 'group' => 'social', 'label' => 'YouTube URL'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
