<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $groups = [
            'general' => ['label' => 'Umum', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>'],
            'contact' => ['label' => 'Kontak', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>'],
            'social' => ['label' => 'Media Sosial', 'icon' => '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>'],
        ];

        $defaultSettings = [
            // General
            ['key' => 'company_name', 'value' => 'PT Sienative Digital Indonesia', 'type' => 'text', 'group' => 'general', 'label' => 'Nama Perusahaan'],
            ['key' => 'company_logo', 'value' => '', 'type' => 'image', 'group' => 'general', 'label' => 'Logo Perusahaan (Kosongkan jika menggunakan teks)'],
            ['key' => 'hero_title', 'value' => 'Solusi Digital Terpadu untuk Bisnis Anda', 'type' => 'text', 'group' => 'general', 'label' => 'Teks Utama Hero (Gunakan *kata* untuk warna gradien)'],
            ['key' => 'hero_subtitle', 'value' => 'Kami membantu perusahaan bertransformasi ke era digital dengan teknologi terbaik.', 'type' => 'textarea', 'group' => 'general', 'label' => 'Subteks Hero'],
            ['key' => 'company_description', 'value' => 'Konsultan IT & penyedia solusi SaaS ERP terpercaya untuk transformasi digital bisnis Indonesia.', 'type' => 'textarea', 'group' => 'general', 'label' => 'Deskripsi Singkat (Footer)'],

            // Contact
            ['key' => 'contact_email', 'value' => 'hello@sienative.co.id', 'type' => 'email', 'group' => 'contact', 'label' => 'Email'],
            ['key' => 'contact_phone', 'value' => '+62 812 3456 7890', 'type' => 'tel', 'group' => 'contact', 'label' => 'Telepon'],
            ['key' => 'contact_whatsapp', 'value' => '6281234567890', 'type' => 'tel', 'group' => 'contact', 'label' => 'Nomor WhatsApp (tanpa +)'],
            ['key' => 'contact_address', 'value' => 'Tangerang, Indonesia', 'type' => 'text', 'group' => 'contact', 'label' => 'Alamat Lengkap'],
            ['key' => 'operating_hours', 'value' => 'Senin - Jumat: 09:00 - 18:00 WIB', 'type' => 'text', 'group' => 'contact', 'label' => 'Jam Operasional'],

            // Social
            ['key' => 'social_instagram', 'value' => '', 'type' => 'url', 'group' => 'social', 'label' => 'Instagram URL'],
            ['key' => 'social_linkedin', 'value' => '', 'type' => 'url', 'group' => 'social', 'label' => 'LinkedIn URL'],
            ['key' => 'social_twitter', 'value' => '', 'type' => 'url', 'group' => 'social', 'label' => 'Twitter URL'],
        ];

        foreach ($defaultSettings as $def) {
            Setting::firstOrCreate(
                ['key' => $def['key']],
                $def
            );
        }

        $settings = Setting::all()->groupBy('group');

        return view('admin.settings.index', compact('groups', 'settings'));
    }

    public function update(Request $request)
    {
        $settings = Setting::all();

        foreach ($settings as $setting) {
            if ($setting->type === 'image') {
                if ($request->hasFile($setting->key)) {
                    $file = $request->file($setting->key);
                    // Validate: max 10MB
                    if ($file->getSize() > 10 * 1024 * 1024) {
                        return back()->withErrors([$setting->key => 'Ukuran gambar maksimal 10MB.']);
                    }
                    // Convert to base64 data URI — no filesystem / symlink needed
                    $mime = $file->getMimeType();
                    $base64 = base64_encode(file_get_contents($file->getRealPath()));
                    $setting->update(['value' => "data:{$mime};base64,{$base64}"]);
                }
            } elseif ($request->has($setting->key)) {
                $setting->update(['value' => $request->input($setting->key) ?? '']);
            }
        }

        Setting::clearCache();

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
