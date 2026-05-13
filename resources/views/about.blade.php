@extends('layouts.app')

@section('title', 'Tentang Kami | Sienative Digital Indonesia — IT Consultant Terpercaya')
@section('meta-description', 'Kenali tim Sienative Digital Indonesia — konsultan IT berpengalaman yang melayani UMKM, SME, sekolah, klinik, dan korporasi di Indonesia dengan solusi infrastruktur digital yang andal dan terkelola.')
@section('meta-keywords', 'Tentang Sienative, Profil IT Sienative, Visi Misi IT Indonesia, Engineer IT Professional')
@section('og-title', 'Tentang Kami | Sienative Digital Indonesia — IT Consultant Terpercaya')
@section('og-description', 'Kenali tim Sienative Digital Indonesia — konsultan IT berpengalaman yang melayani UMKM, SME, sekolah, klinik, dan korporasi di Indonesia dengan solusi infrastruktur digital yang andal dan terkelola.')
@section('canonical', route('about'))

@section('content')
    {{-- Hero Section --}}
    <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
        <div class="absolute inset-0 dot-pattern opacity-10"></div>
        <div class="absolute top-20 right-20 w-72 h-72 bg-purple-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-80 h-80 bg-primary-600/10 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm text-xs font-medium text-purple-300 mb-6 border border-white/10 animate-fade-in">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Profil Perusahaan
            </div>
            <h1 class="text-4xl sm:text-6xl font-extrabold text-white mb-6 animate-fade-in-up leading-tight">
                Dibangun oleh <span class="gradient-text">Engineer</span>,<br>Dijalankan untuk Bisnis.
            </h1>
            <p class="text-lg sm:text-xl text-slate-400 max-w-3xl mx-auto animate-fade-in-up delay-100 leading-relaxed font-light">
                Kami adalah tim teknisi IT dengan pengalaman lintas industri, yang percaya bahwa infrastruktur digital yang baik adalah fondasi dari setiap bisnis yang sukses.
            </p>
        </div>
    </section>

    {{-- Story Section --}}
    <section class="py-20 lg:py-28 bg-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-primary-50/50 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div data-animate class="fade-in-up">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-50 text-xs font-medium text-primary-600 mb-6 border border-primary-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Cerita Kami
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-8 leading-tight">Keyakinan Sederhana untuk <span class="gradient-text-blue">Bisnis Indonesia</span></h2>
                    
                    <div class="prose prose-slate prose-lg max-w-none text-slate-600 leading-relaxed space-y-6">
                        <p>
                            <strong class="text-slate-900">Sienative Digital Indonesia</strong> berdiri dari satu keyakinan sederhana: setiap bisnis di Indonesia — besar maupun kecil — berhak mendapatkan infrastruktur IT sekelas enterprise, tanpa harus memiliki tim IT internal yang besar.
                        </p>
                        <p>
                            Kami tahu seperti apa rasanya ketika jaringan kantor tiba-tiba down di tengah hari kerja. Kami tahu bagaimana paniknya ketika server tidak bisa diakses saat ratusan pelanggan menunggu. Dan kami tahu betapa frustasinya ketika tim IT Anda harus memilih antara membangun hal baru atau menjaga sistem lama tetap berjalan.
                        </p>
                        <p>
                            Itulah mengapa kami membangun Sienative — sebagai mitra teknis yang bisa Anda andalkan sepenuhnya. Bukan konsultan yang datang, memberi rekomendasi, lalu pergi. Kami ada di sini untuk jangka panjang, memastikan setiap lapisan infrastruktur IT Anda dirancang untuk bertumbuh bersama bisnis Anda.
                        </p>
                    </div>
                </div>
                
                <div class="relative lg:pl-8" data-animate>
                    <div class="absolute inset-0 bg-gradient-to-tr from-primary-100 to-accent-100 rounded-[2.5rem] transform rotate-3 scale-105 -z-10"></div>
                    <img src="https://images.unsplash.com/photo-1531482615713-2afd69097998?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Tim Engineer Sienative" class="rounded-[2rem] shadow-xl border border-white object-cover aspect-[4/3] w-full relative z-10">
                    
                    <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl shadow-xl border border-slate-100 flex items-center gap-4 animate-bounce-slow z-20">
                        <div class="w-14 h-14 bg-gradient-to-br from-primary-500 to-primary-700 text-white rounded-xl flex items-center justify-center">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-500 font-bold uppercase tracking-wider">Expertise Kami</p>
                            <p class="text-lg font-bold text-slate-900">Digital Infrastructure</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Expertise Section --}}
    <section class="py-24 bg-slate-50 relative border-y border-slate-200 overflow-hidden">
        <div class="absolute top-1/2 left-0 w-96 h-96 bg-primary-100 rounded-full blur-3xl opacity-50 -translate-x-1/2"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-200 text-xs font-bold text-slate-700 mb-6 uppercase tracking-widest">Kompetensi Kami</div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-6">Keahlian Mendalam Lintas Domain</h2>
                <p class="text-lg text-slate-600 max-w-2xl mx-auto">Tim kami membawa keahlian mendalam di seluruh lapisan infrastruktur digital modern:</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $expertises = [
                        [
                            'title' => 'Network Engineering',
                            'desc' => 'Membangun dan mengelola jaringan yang stabil untuk kantor, sekolah, kafe, klinik, hingga gedung multi-lantai.',
                            'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071a9.9 9.9 0 0114.142 0M2.006 7.05a15 15 0 0121.988 0"/></svg>',
                            'color' => 'primary'
                        ],
                        [
                            'title' => 'Cloud Architecture',
                            'desc' => 'Merancang dan mengoptimalkan infrastruktur di AWS dan GCP, dari setup sederhana hingga arsitektur multi-region yang kompleks.',
                            'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>',
                            'color' => 'accent'
                        ],
                        [
                            'title' => 'DevOps & Automation',
                            'desc' => 'Membangun pipeline CI/CD yang mempercepat deployment dan meminimalkan human error di lingkungan produksi.',
                            'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>',
                            'color' => 'indigo'
                        ],
                        [
                            'title' => 'Software Development',
                            'desc' => 'Mengembangkan aplikasi web dan mobile yang bukan hanya fungsional, tapi siap scale bersama pertumbuhan bisnis Anda.',
                            'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>',
                            'color' => 'purple'
                        ],
                        [
                            'title' => 'Server & Hybrid Infrastructure',
                            'desc' => 'Mengelola server lokal, cloud, dan hybrid — memberikan fleksibilitas dan kontrol penuh atas data dan sistem Anda.',
                            'icon' => '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>',
                            'color' => 'rose'
                        ],
                    ];
                @endphp

                @foreach($expertises as $item)
                    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-xl transition-all duration-500 group">
                        <div class="w-16 h-16 bg-{{ $item['color'] }}-50 rounded-2xl flex items-center justify-center mb-6 text-{{ $item['color'] }}-600 group-hover:bg-{{ $item['color'] }}-600 group-hover:text-white transition-all duration-300">
                            {!! $item['icon'] !!}
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-4">{{ $item['title'] }}</h3>
                        <p class="text-slate-600 leading-relaxed text-sm">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Vision & Mission --}}
    <section class="py-24 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 lg:gap-24 items-start">
                {{-- Vision Card --}}
                <div class="sticky top-28">
                    <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-[3rem] p-10 sm:p-14 relative overflow-hidden shadow-2xl">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-primary-500/20 rounded-full blur-3xl -mr-20 -mt-20"></div>
                        <div class="relative z-10">
                            <div class="w-16 h-16 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center text-white mb-8 border border-white/20">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </div>
                            <h2 class="text-4xl font-extrabold text-white mb-6">Visi Kami</h2>
                            <p class="text-xl sm:text-2xl text-slate-300 leading-relaxed font-light italic">
                                "Menjadi mitra infrastruktur digital terpercaya bagi bisnis Indonesia — dari UMKM hingga korporasi — yang mendorong pertumbuhan melalui teknologi yang andal, aman, dan efisien."
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Mission List --}}
                <div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-10 leading-tight">Misi Menuju <span class="gradient-text">Excellence</span></h2>
                    
                    <div class="space-y-12">
                        @php
                            $missions = [
                                [
                                    'title' => 'Membangun infrastruktur IT yang benar sejak awal.',
                                    'desc' => 'Kami tidak membangun sistem untuk hari ini saja. Setiap arsitektur yang kami rancang mempertimbangkan skalabilitas, keamanan, dan efisiensi untuk 3–5 tahun ke depan.'
                                ],
                                [
                                    'title' => 'Menghadirkan standar enterprise ke bisnis semua skala.',
                                    'desc' => 'Keandalan sistem kelas enterprise bukan hak eksklusif perusahaan besar. Kami menghadirkannya untuk UMKM, sekolah, klinik, dan bisnis menengah di seluruh Indonesia.'
                                ],
                                [
                                    'title' => 'Menjadi ekstensi tim IT klien, bukan sekadar vendor.',
                                    'desc' => 'Kami bekerja sebagai bagian dari tim Anda — memahami konteks bisnis, berkomunikasi dengan bahasa yang Anda mengerti, dan selalu ada saat dibutuhkan.'
                                ],
                                [
                                    'title' => 'Memberikan transparansi penuh dalam setiap engagement.',
                                    'desc' => 'Tidak ada biaya tersembunyi, tidak ada rekomendasi yang berlebihan. Kami hanya merekomendasikan apa yang benar-benar dibutuhkan bisnis Anda.'
                                ]
                            ];
                        @endphp

                        @foreach($missions as $index => $mission)
                            <div class="flex gap-6 group">
                                <div class="shrink-0">
                                    <div class="w-12 h-12 rounded-2xl bg-primary-50 text-primary-600 flex items-center justify-center font-bold text-lg border border-primary-100 group-hover:bg-primary-600 group-hover:text-white transition-all duration-300">
                                        {{ $index + 1 }}
                                    </div>
                                </div>
                                <div>
                                    <h4 class="text-xl font-bold text-slate-900 mb-3 leading-tight">{{ $mission['title'] }}</h4>
                                    <p class="text-slate-600 leading-relaxed">{{ $mission['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-24 bg-slate-900">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl sm:text-4xl font-extrabold text-white mb-6">Siap Bertumbuh Bersama Kami?</h2>
            <p class="text-slate-400 mb-10 max-w-2xl mx-auto leading-relaxed text-lg">Mari kita bangun fondasi digital yang tangguh untuk masa depan bisnis Anda.</p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('team') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-3 px-8 py-4 bg-primary-600 text-white font-bold rounded-2xl shadow-lg hover:bg-primary-500 transition-all duration-300">
                    Kenali Tim Kami Lebih Dalam
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </a>
                <a href="{{ route('contact') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-3 px-8 py-4 bg-white/10 backdrop-blur-sm text-white font-bold rounded-2xl border border-white/10 hover:bg-white/20 transition-all duration-300">
                    Mulai Konsultasi Gratis
                </a>
            </div>
        </div>
    </section>

@endsection
