<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Apa saja layanan utama yang ditawarkan Sienative Digital Indonesia?',
                'answer' => 'Kami menyediakan layanan IT Consulting, Custom Software Development, System Integration, Cloud Solutions, serta produk SaaS ERP yang mencakup Warehouse Management, Point of Sale (POS), Inventory System, dan lainnya.',
                'sort_order' => 1,
            ],
            [
                'question' => 'Apakah produk SaaS ERP bisa di-custom sesuai kebutuhan bisnis saya?',
                'answer' => 'Tentu! Semua produk SaaS kami dirancang dengan arsitektur modular sehingga dapat disesuaikan dengan workflow dan kebutuhan spesifik bisnis Anda. Tim kami akan melakukan analisis kebutuhan terlebih dahulu sebelum implementasi.',
                'sort_order' => 2,
            ],
            [
                'question' => 'Berapa lama waktu implementasi rata-rata untuk sistem ERP?',
                'answer' => 'Waktu implementasi bervariasi tergantung kompleksitas dan skala bisnis Anda. Untuk skala kecil-menengah, implementasi biasanya membutuhkan waktu 2-4 minggu. Untuk enterprise, bisa memakan waktu 1-3 bulan termasuk pelatihan tim.',
                'sort_order' => 3,
            ],
            [
                'question' => 'Bagaimana model pricingnya? Apakah ada biaya tersembunyi?',
                'answer' => 'Kami menawarkan model subscription bulanan yang transparan tanpa biaya tersembunyi. Harga sudah termasuk hosting, maintenance, dan support teknis. Kami juga menyediakan free trial agar Anda bisa mencoba sebelum berlangganan.',
                'sort_order' => 4,
            ],
            [
                'question' => 'Apakah data saya aman di platform Sienative?',
                'answer' => 'Keamanan data adalah prioritas utama kami. Kami menggunakan enkripsi SSL/TLS, backup harian otomatis, serta server yang berlokasi di data center berstandar internasional. Kami juga menerapkan role-based access control untuk setiap pengguna.',
                'sort_order' => 5,
            ],
            [
                'question' => 'Bagaimana proses support teknis jika terjadi kendala?',
                'answer' => 'Tim support kami tersedia 24/7 melalui WhatsApp, email, dan ticketing system. Untuk klien prioritas, kami menyediakan dedicated account manager. Rata-rata response time kami di bawah 30 menit pada jam operasional.',
                'sort_order' => 6,
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }
    }
}
