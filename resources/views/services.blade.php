@extends('layouts.app')

@section('title', 'Layanan IT Profesional | Managed Network, Cloud, DevOps & More — Sienative')
@section('meta-description', 'Temukan layanan IT lengkap dari Sienative: managed network service, cloud infrastructure AWS/GCP, DevOps CI/CD, pengembangan web & mobile, server management, dan IT audit. Satu mitra untuk semua kebutuhan IT bisnis Anda.')
@section('meta-keywords', 'Managed Network, Cloud AWS GCP, DevOps Indonesia, Web Mobile App, Server Management, IT Support Retainer, IT Audit Consulting')
@section('og-title', 'Layanan IT Profesional | Managed Network, Cloud, DevOps & More — Sienative')
@section('og-description', 'Temukan layanan IT lengkap dari Sienative: managed network service, cloud infrastructure AWS/GCP, DevOps CI/CD, pengembangan web & mobile, server management, dan IT audit.')
@section('canonical', route('services'))

@section('content')
    {{-- Hero Section --}}
    <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 border-b border-white/10">
        <div class="absolute inset-0 dot-pattern opacity-10"></div>
        <div class="absolute top-20 left-20 w-72 h-72 bg-primary-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-80 h-80 bg-accent-600/10 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm text-xs font-medium text-primary-300 mb-6 border border-white/10 animate-fade-in">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Layanan Profesional
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-7xl font-extrabold text-white mb-6 animate-fade-in-up tracking-tight leading-tight">
                Solusi IT Lengkap.<br><span class="gradient-text">Satu Tim yang Andal.</span>
            </h1>
            <p class="text-lg sm:text-xl text-slate-400 max-w-3xl mx-auto animate-fade-in-up delay-100 leading-relaxed font-light">
                Setiap layanan kami dirancang untuk memberikan hasil bisnis yang nyata — bukan sekadar pemenuhan spesifikasi teknis.
            </p>
        </div>
    </section>

    {{-- Services Grid --}}
    <section class="py-24 bg-slate-50 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-primary-50/50 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            @php
                $services = [
                    [
                        'title' => 'Managed Network Service',
                        'subheadline' => 'Jaringan Stabil = Bisnis yang Tidak Terganggu',
                        'description' => 'Kami merancang, membangun, dan mengelola jaringan LAN/WAN, WiFi enterprise, VPN, dan firewall untuk kantor, sekolah, klinik, kafe, dan gedung komersial. Termasuk monitoring 24/7 dan pemeliharaan berkala.',
                        'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071a9.9 9.9 0 0114.142 0M2.006 7.05a15 15 0 0121.988 0"/></svg>',
                        'color' => 'primary'
                    ],
                    [
                        'title' => 'Cloud Infrastructure',
                        'subheadline' => 'Skalabilitas AWS & GCP tanpa Kerumitan',
                        'description' => 'Dari arsitektur cloud yang efisien hingga migrasi sistem lama — tim kami memastikan infrastruktur cloud Anda berperforma optimal, aman, dan efisien dari sisi biaya. Termasuk retainer monitoring dan cost optimization.',
                        'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>',
                        'color' => 'accent'
                    ],
                    [
                        'title' => 'DevOps & CI/CD Pipeline',
                        'subheadline' => 'Deployment Lebih Cepat, Risiko Lebih Rendah',
                        'description' => 'Kami membangun pipeline otomasi mulai dari Docker, Kubernetes, GitHub Actions, hingga Terraform — sehingga tim developer Anda dapat release fitur lebih cepat dengan confidence penuh di lingkungan produksi.',
                        'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>',
                        'color' => 'indigo'
                    ],
                    [
                        'title' => 'Web & Mobile App Development',
                        'subheadline' => 'Aplikasi yang Bukan Hanya Indah, Tapi Scalable',
                        'description' => 'Dari website company profile hingga sistem manajemen internal dan aplikasi mobile Android/iOS — kami membangun produk digital yang sesuai proses bisnis Anda, dengan arsitektur yang siap tumbuh bersama bisnis Anda.',
                        'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>',
                        'color' => 'purple'
                    ],
                    [
                        'title' => 'Server Management',
                        'subheadline' => 'Lokal, Cloud, atau Hybrid — Kami Kelola Semuanya',
                        'description' => 'Setup dan pengelolaan server fisik, NAS, virtualisasi (VMware/Proxmox), Linux server, hingga hybrid infrastructure. Termasuk backup strategy, disaster recovery, dan kapasitas planning untuk pertumbuhan bisnis Anda.',
                        'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>',
                        'color' => 'rose'
                    ],
                    [
                        'title' => 'IT Support & Maintenance Retainer',
                        'subheadline' => 'Tim IT Anda, Tanpa Biaya Rekrutmen',
                        'description' => 'Dukungan teknis harian via remote helpdesk dan onsite visit terjadwal. Kontrak bulanan/tahunan yang memberikan ketenangan pikiran: ada tim ahli yang selalu siap ketika Anda butuhkan — tanpa perlu merekrut staf IT sendiri.',
                        'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>',
                        'color' => 'teal'
                    ],
                    [
                        'title' => 'IT Audit & Consulting',
                        'subheadline' => 'Kenali Kondisi IT Anda yang Sebenarnya',
                        'description' => 'Audit menyeluruh terhadap infrastruktur, keamanan, dan efisiensi sistem IT Anda. Hasilnya: roadmap transformasi digital yang realistis, prioritas investasi yang tepat, dan pemilihan teknologi yang sesuai anggaran dan tujuan bisnis.',
                        'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>',
                        'color' => 'amber'
                    ]
                ];
            @endphp

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($services as $index => $service)
                    <div class="group bg-white rounded-3xl p-8 shadow-sm border border-slate-100 hover:shadow-2xl hover:shadow-{{ $service['color'] }}-600/5 transition-all duration-500 hover:-translate-y-2 flex flex-col" data-animate>
                        <div class="w-16 h-16 bg-{{ $service['color'] }}-50 rounded-2xl flex items-center justify-center text-{{ $service['color'] }}-600 mb-6 group-hover:scale-110 transition-transform duration-500">
                            {!! $service['icon'] !!}
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">{{ $service['title'] }}</h3>
                        <p class="text-sm font-semibold text-{{ $service['color'] }}-600 mb-4">{{ $service['subheadline'] }}</p>
                        <p class="text-slate-600 leading-relaxed text-sm flex-grow">
                            {{ $service['description'] }}
                        </p>
                        <div class="mt-8 pt-6 border-t border-slate-50 flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">Layanan {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-300 group-hover:bg-{{ $service['color'] }}-600 group-hover:text-white transition-colors duration-300">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Custom CTA Card inside grid for 8th slot (empty) --}}
                <div class="group bg-gradient-to-br from-primary-600 to-primary-700 rounded-3xl p-8 shadow-lg shadow-primary-600/20 hover:shadow-primary-600/30 transition-all duration-500 flex flex-col justify-center items-center text-center">
                    <div class="w-16 h-16 bg-white/10 rounded-full flex items-center justify-center text-white mb-6 animate-pulse">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-4">Butuh Solusi Khusus?</h3>
                    <p class="text-white/80 text-sm mb-8 leading-relaxed">
                        Kami siap merancang solusi yang spesifik sesuai tantangan unik bisnis Anda.
                    </p>
                    <a href="{{ route('contact') }}" class="px-6 py-3 bg-white text-primary-700 font-bold rounded-xl hover:bg-slate-50 transition-colors shadow-sm">
                        Hubungi Tim Ahli
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    {{-- Process --}}
    <div class="py-12 bg-white relative border-t border-slate-100">
        @include('sections.process')
    </div>

    {{-- CTA Section --}}
    <section class="py-24 bg-gradient-to-br from-slate-900 to-slate-800 relative overflow-hidden">
        <div class="absolute inset-0 dot-pattern opacity-10"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary-600/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10" data-animate>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white mb-6">Diskusikan Kebutuhan IT Bisnis Anda</h2>
            <p class="text-lg text-slate-300 mb-10 max-w-2xl mx-auto font-light leading-relaxed">
                Mari berkolaborasi untuk membangun infrastruktur yang tangguh dan aplikasi yang cerdas untuk masa depan bisnis Anda.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('contact') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-3 px-8 py-4 bg-primary-600 text-white font-bold rounded-2xl shadow-lg shadow-primary-600/30 hover:bg-primary-500 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    Mulai Konsultasi Gratis
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <a href="https://wa.me/{{ \App\Models\Setting::get('contact_whatsapp') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-3 px-8 py-4 bg-white/5 backdrop-blur-sm text-white font-bold rounded-2xl border border-white/10 hover:bg-white/10 transition-all duration-300">
                    Chat via WhatsApp
                </a>
            </div>
        </div>
    </section>

@endsection
