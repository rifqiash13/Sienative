@extends('layouts.app')

@section('title', 'Produk Aplikasi & Solusi SaaS ERP - Sienative')
@section('meta-description', 'Ekosistem produk sistem informasi dan ERP berbasis cloud buatan Sienative Digital Indonesia. Menjadi tulang punggung operasional digital perusahaan Anda.')
@section('meta-keywords', 'Produk ERP, Aplikasi POS, Warehouse Management, Sistem Informasi Cloud, SaaS B2B, Software Kasir')
@section('og-title', 'Ekosistem Produk Digital - Sienative')
@section('og-description', 'Suite SaaS terintegrasi untuk menyederhanakan, mengotomatisasi, dan mempercepat pertumbuhan operasional bisnis Anda dari hulu ke hilir.')
@section('canonical', route('products'))

@section('content')
    {{-- Hero Section --}}
    <section class="relative pt-32 pb-24 overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 border-b border-white/10">
        <div class="absolute inset-0 dot-pattern opacity-10"></div>
        <div class="absolute top-20 left-10 w-96 h-96 bg-accent-600/20 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 bg-primary-600/20 rounded-full blur-[100px]"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center mt-8">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-800/50 backdrop-blur-md text-xs font-semibold text-accent-300 mb-8 border border-slate-700 fade-in-up">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Software-as-a-Service Ekosistem
            </div>
            <h1 class="text-3xl sm:text-5xl lg:text-7xl font-extrabold text-white mb-4 sm:mb-6 fade-in-up delay-100 tracking-tight leading-tight">
                Infrastruktur Digital<br><span class="gradient-text">Bisnis Modern</span>
            </h1>
            <p class="text-lg lg:text-xl text-slate-400 max-w-3xl mx-auto fade-in-up delay-200 leading-relaxed font-light">
                Suite aplikasi berbasis cloud modular yang dirancang secara khusus untuk mendigitalkan, mengotomatisasi, dan mengeskalasi setiap aspek operasional perusahaan Anda.
            </p>
        </div>
    </section>

    {{-- Story/Philosophy Section --}}
    <section class="py-24 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div data-animate class="fade-in-up">
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mb-6 leading-tight">
                        Dibangun untuk <span class="gradient-text-blue">Kinerja & Keandalan</span> Tanpa Kompromi
                    </h2>
                    <div class="w-16 h-1.5 bg-gradient-to-r from-accent-500 to-primary-500 rounded-full mb-8"></div>
                    <p class="text-lg text-slate-600 leading-relaxed mb-6">
                        Setiap produk dalam ekosistem Sienative dirancang dengan fondasi arsitektur <em>enterprise-grade</em> yang memastikan stabilitas tinggi, perlindungan data maksimal, dan performa yang konsisten.
                    </p>
                    <p class="text-lg text-slate-600 leading-relaxed mb-8">
                        Kami tidak sekadar membuat aplikasi. Kami membangun infrastruktur penyelesaian masalah yang terintegrasi secara mulus, memberikan visibilitas penuh atas operasional bisnis Anda melalui antarmuka yang intuitif dan mudah dipahami.
                    </p>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="flex flex-col">
                            <span class="text-3xl font-extrabold text-slate-900 mb-2 tracking-tight">99.9%</span>
                            <span class="text-sm text-slate-500 font-medium">Uptime Guarantee System</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-3xl font-extrabold text-accent-600 mb-2 tracking-tight">100%</span>
                            <span class="text-sm text-slate-500 font-medium">Terintegrasi Antar Modul</span>
                        </div>
                    </div>
                </div>
                <div class="relative lg:pl-10" data-animate>
                    <div class="absolute inset-0 bg-gradient-to-bl from-accent-100 to-primary-50 rounded-[3rem] transform -rotate-3 scale-105 -z-10"></div>
                    <div class="bg-slate-900 rounded-[2.5rem] p-8 shadow-2xl relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-accent-500/10 rounded-full blur-3xl"></div>
                        <div class="flex items-center gap-3 mb-8">
                            <div class="flex gap-1.5">
                                <div class="w-3 h-3 rounded-full bg-rose-500"></div>
                                <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                                <div class="w-3 h-3 rounded-full bg-emerald-500"></div>
                            </div>
                            <div class="h-6 w-full bg-slate-800 rounded-md opacity-50"></div>
                        </div>
                        <div class="space-y-4">
                            <div class="h-4 w-3/4 bg-slate-800/80 rounded"></div>
                            <div class="h-4 w-full bg-slate-800/50 rounded"></div>
                            <div class="h-4 w-5/6 bg-slate-800/50 rounded"></div>
                            <div class="grid grid-cols-3 gap-4 mt-8 pt-4 border-t border-slate-700/50">
                                <div class="h-20 bg-primary-600/20 rounded-xl border border-primary-500/30"></div>
                                <div class="h-20 bg-accent-600/20 rounded-xl border border-accent-500/30"></div>
                                <div class="h-20 bg-purple-600/20 rounded-xl border border-purple-500/30"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Products Showcase Section --}}
    <section class="py-24 bg-slate-50 relative border-t border-slate-200 overflow-hidden" id="showcase">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-primary-50/50 rounded-full blur-3xl -translate-y-1/2 translate-x-1/4"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-accent-50/50 rounded-full blur-3xl translate-y-1/2 -translate-x-1/4"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20" data-animate>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-accent-50 text-xs font-bold tracking-widest uppercase text-accent-700 mb-6 border border-accent-200">
                    Katalog SaaS
                </div>
                <h2 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 mb-6 leading-tight">Portofolio <span class="gradient-text">Produk SaaS</span></h2>
                <p class="text-lg text-slate-600 leading-relaxed">
                    Lebih dari sekadar software, kami menghadirkan ekosistem sistem yang saling terkoneksi untuk mentransformasi cara kerja tim, mengelola data, dan melayani pelanggan Anda.
                </p>
            </div>

            <div class="space-y-12 lg:space-y-16">
                @forelse($products as $index => $product)
                    <div class="bg-white rounded-[2.5rem] p-8 lg:p-14 shadow-sm border border-slate-100 hover:shadow-2xl hover:shadow-{{ $product->color }}-600/10 transition-all duration-500 relative group overflow-hidden" data-animate>
                        <div class="absolute inset-0 bg-gradient-to-br from-{{ $product->color }}-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                        
                        <div class="grid lg:grid-cols-12 gap-10 items-center relative z-10">
                            <div class="lg:col-span-8 {{ $index % 2 == 1 ? 'lg:order-2' : '' }}">
                                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-{{ $product->color }}-500 to-{{ $product->color }}-700 flex items-center justify-center text-white mb-6 shadow-lg shadow-{{ $product->color }}-500/30 group-hover:scale-110 transition-transform duration-500">
                                    @if($product->icon)
                                        {!! $product->icon !!}
                                    @else
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    @endif
                                </div>
                                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 mb-4">{{ $product->title }}</h3>
                                <p class="text-lg text-slate-600 leading-relaxed mb-8 max-w-2xl">
                                    {{ $product->description }}
                                </p>
                                
                                @if($product->features && count($product->features) > 0)
                                    <div class="grid sm:grid-cols-2 gap-4 mb-8">
                                        @foreach($product->features as $feature)
                                            <div class="flex items-start gap-3 bg-white/50 backdrop-blur border border-slate-100 p-3 rounded-xl shadow-sm">
                                                <div class="w-6 h-6 rounded-full bg-{{ $product->color }}-100 flex items-center justify-center shrink-0 mt-0.5">
                                                    <svg class="w-3.5 h-3.5 text-{{ $product->color }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                </div>
                                                <span class="text-slate-700 font-medium text-sm">{{ $feature }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                
                                <a href="{{ route('contact') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-2 px-6 py-3 bg-slate-900 text-white text-sm font-bold rounded-xl shadow-lg hover:bg-{{ $product->color }}-600 hover:-translate-y-1 transition-all duration-300">
                                    Konsultasi Implementasi
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>

                            <div class="lg:col-span-4 flex justify-center {{ $index % 2 == 1 ? 'lg:order-1' : '' }}">
                                <div class="w-48 h-48 lg:w-64 lg:h-64 bg-{{ $product->color }}-50 rounded-full flex items-center justify-center border-[8px] border-white shadow-xl relative group-hover:rotate-[15deg] transition-transform duration-700">
                                    <div class="absolute inset-0 border border-{{ $product->color }}-200 rounded-full scale-110 opacity-50 group-hover:scale-[1.15] transition-transform duration-700 delay-100"></div>
                                    <div class="absolute inset-0 border border-{{ $product->color }}-100 rounded-full scale-125 opacity-20 group-hover:scale-150 transition-transform duration-700 delay-200"></div>
                                    <svg class="w-24 h-24 lg:w-32 lg:h-32 text-{{ $product->color }}-500 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    {{-- Fallback static products --}}
                    @php
                        $staticProducts = [
                            ['title' => 'ERP System Enterprise', 'color' => 'primary', 'desc' => 'Sistem ERP terintegrasi skala enterprise untuk mengelola seluruh proses bisnis Anda mulai dari keuangan, SDM, hingga manajemen rantai pasok (supply chain) dalam satu platform terpusat.', 'features' => ['Multi-company & Multi-branch', 'Real-time Dashboard & Report', 'Role-based Access Control', 'Automated Financial Journals'], 'icon' => '<svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>'],
                            ['title' => 'Point of Sale (POS) Cloud', 'color' => 'accent', 'desc' => 'Sistem kasir cerdas berbasis cloud yang menawarkan performa luar biasa cepat, antarmuka intuitif untuk kasir, dan terintegrasi langsung dengan manajemen inventaris pusat.', 'features' => ['Multi-payment & E-Wallet Integration', 'Offline Mode Auto-sync', 'Hardware Integration Ready', 'Realtime Sales Analytics'], 'icon' => '<svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>'],
                            ['title' => 'Warehouse Management System', 'color' => 'purple', 'desc' => 'Transformasi pergudangan dengan sistem WMS komprehensif. Pantau mutasi stok secara real-time antar cabang, manfaatkan efisiensi scanning barcode cerdas, dan mitigasi kehabisan stok otomatis.', 'features' => ['Mobile Barcode & QR Scanning', 'Multi-warehouse & Location Mapping', 'Automated Low Stock Alerts', 'Stock Opname & Adjustments'], 'icon' => '<svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>'],
                        ];
                    @endphp
                    @foreach($staticProducts as $index => $sp)
                        <div class="bg-white rounded-[2.5rem] p-8 lg:p-14 shadow-sm border border-slate-100 hover:shadow-2xl hover:shadow-{{ $sp['color'] }}-600/10 transition-all duration-500 relative group overflow-hidden" data-animate>
                            <div class="absolute inset-0 bg-gradient-to-br from-{{ $sp['color'] }}-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>
                            
                            <div class="grid lg:grid-cols-12 gap-10 items-center relative z-10">
                                <div class="lg:col-span-8 {{ $index % 2 == 1 ? 'lg:order-2' : '' }}">
                                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-{{ $sp['color'] }}-500 to-{{ $sp['color'] }}-700 flex items-center justify-center text-white mb-6 shadow-lg shadow-{{ $sp['color'] }}-500/30 group-hover:scale-110 transition-transform duration-500">
                                        {!! $sp['icon'] !!}
                                    </div>
                                    <h3 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 mb-4">{{ $sp['title'] }}</h3>
                                    <p class="text-lg text-slate-600 leading-relaxed mb-8 max-w-2xl">
                                        {{ $sp['desc'] }}
                                    </p>
                                    
                                    <div class="grid sm:grid-cols-2 gap-4 mb-8">
                                        @foreach($sp['features'] as $f)
                                            <div class="flex items-start gap-3 bg-white/50 backdrop-blur border border-slate-100 p-3 rounded-xl shadow-sm">
                                                <div class="w-6 h-6 rounded-full bg-{{ $sp['color'] }}-100 flex items-center justify-center shrink-0 mt-0.5">
                                                    <svg class="w-3.5 h-3.5 text-{{ $sp['color'] }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                </div>
                                                <span class="text-slate-700 font-medium text-sm">{{ $f }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                    
                                    <a href="{{ route('contact') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-2 px-6 py-3 bg-slate-900 text-white text-sm font-bold rounded-xl shadow-lg hover:bg-{{ $sp['color'] }}-600 hover:-translate-y-1 transition-all duration-300">
                                        Konsultasi Implementasi
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </a>
                                </div>

                                <div class="lg:col-span-4 flex justify-center {{ $index % 2 == 1 ? 'lg:order-1' : '' }}">
                                    <div class="w-48 h-48 lg:w-64 lg:h-64 bg-{{ $sp['color'] }}-50 rounded-full flex items-center justify-center border-[8px] border-white shadow-xl relative group-hover:rotate-[15deg] transition-transform duration-700">
                                        <div class="absolute inset-0 border border-{{ $sp['color'] }}-200 rounded-full scale-110 opacity-50 group-hover:scale-[1.15] transition-transform duration-700 delay-100"></div>
                                        <div class="absolute inset-0 border border-{{ $sp['color'] }}-100 rounded-full scale-125 opacity-20 group-hover:scale-150 transition-transform duration-700 delay-200"></div>
                                        <svg class="w-24 h-24 lg:w-32 lg:h-32 text-{{ $sp['color'] }}-500 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-24 bg-gradient-to-br from-slate-900 to-slate-800 relative border-t border-slate-700/50 overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary-600/30 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/3"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10" data-animate>
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-800 border border-slate-700 text-xs font-bold tracking-widest text-white mb-6 uppercase">
                Free Trial & Enterprise Plan
            </div>
            <h2 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-white mb-6">Jadwalkan Demo Platform Kami</h2>
            <p class="text-lg text-slate-300 font-light mb-10 max-w-2xl mx-auto leading-relaxed">
                Manfaatkan demonstrasi eksklusif hari ini untuk melihat secara langsung bagaimana infrastruktur SaaS Sienative dapat mendorong skala efisiensi tim Anda 10x lipat.
            </p>
            <a href="{{ route('contact') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-3 px-6 py-3 sm:px-8 sm:py-4 text-sm sm:text-base bg-white text-slate-900 font-bold rounded-2xl shadow-lg border border-slate-200 hover:bg-primary-50 hover:text-primary-600 hover:-translate-y-1 transition-all duration-300">
                Pesan Jadwal Demo Gratis
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </section>

@endsection
