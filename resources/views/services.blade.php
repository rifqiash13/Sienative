@extends('layouts.app')

@section('title', 'Layanan Konsultan IT & Software Development - Sienative')
@section('meta-description', 'Berbagai layanan terintegrasi Sienative Digital Indonesia: IT Consulting, Custom Software (ERP, POS), UI/UX Design, Branding, Migrasi Sistem, hingga Server Management.')
@section('meta-keywords', 'Layanan Sienative, IT Consulting, Software Development, UI/UX Design, Branding Digital, Migrasi Sistem, Server Management, ERP, POS')
@section('og-title', 'Layanan Solusi Digital Terintegrasi - Sienative')
@section('og-description', 'Keahlian teknis dan konsultasi strategis dalam satu layanan komprehensif untuk mendigitalkan dan mengembangkan bisnis Anda.')
@section('canonical', route('services'))

@section('content')
    {{-- Hero Section --}}
    <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 border-b border-white/10">
        <div class="absolute inset-0 dot-pattern opacity-10"></div>
        <div class="absolute top-20 left-20 w-72 h-72 bg-primary-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-80 h-80 bg-accent-600/10 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm text-xs font-medium text-primary-300 mb-6 border border-white/10 fade-in-up">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Layanan Profesional
            </div>
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-white mb-6 fade-in-up delay-100 tracking-tight">Keahlian Kami untuk <span class="gradient-text">Bisnis Anda</span></h1>
            <p class="text-lg text-slate-400 max-w-3xl mx-auto fade-in-up delay-200 leading-relaxed">Sienative Digital Indonesia menyediakan berbagai layanan yang mencakup konsultasi teknologi, pengembangan sistem, desain produk digital, hingga pengelolaan infrastruktur server, sehingga klien dapat memperoleh solusi teknologi yang terintegrasi dalam satu layanan.</p>
        </div>
    </section>

    {{-- Main Services Grid --}}
    <section class="py-24 bg-slate-50 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-primary-50 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="space-y-12 lg:space-y-16">
                
                {{-- Service 1: IT Consulting --}}
                <div class="bg-white rounded-[2rem] p-8 lg:p-12 shadow-sm border border-slate-100 hover:shadow-2xl hover:shadow-primary-600/5 transition-all duration-500 overflow-hidden relative group" data-animate>
                    <div class="absolute top-0 right-0 w-64 h-64 bg-primary-50 rounded-bl-full -z-10 group-hover:scale-110 transition-transform duration-700"></div>
                    <div class="grid lg:grid-cols-12 gap-10 items-center">
                        <div class="lg:col-span-4 lg:order-2 flex justify-center">
                            <div class="w-32 h-32 lg:w-48 lg:h-48 bg-primary-100 rounded-full flex items-center justify-center text-primary-600 shadow-inner group-hover:-translate-y-2 transition-transform duration-500">
                                <svg class="w-16 h-16 lg:w-24 lg:h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"/></svg>
                            </div>
                        </div>
                        <div class="lg:col-span-8 lg:order-1">
                            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-primary-50 text-xs font-bold text-primary-700 uppercase tracking-widest mb-4">Konsultasi</div>
                            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6">IT Consulting</h2>
                            <p class="text-lg text-slate-600 leading-relaxed">
                                Kami membantu perusahaan dalam merancang strategi teknologi yang tepat melalui pendekatan konsultatif, mulai dari analisis kebutuhan sistem, perancangan arsitektur teknologi, hingga perencanaan implementasi solusi digital yang sesuai dengan kebutuhan bisnis.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Service 2: Custom Software --}}
                <div class="bg-white rounded-[2rem] p-8 lg:p-12 shadow-sm border border-slate-100 hover:shadow-2xl hover:shadow-accent-600/5 transition-all duration-500 overflow-hidden relative group" data-animate>
                    <div class="absolute top-0 left-0 w-64 h-64 bg-accent-50 rounded-br-full -z-10 group-hover:scale-110 transition-transform duration-700"></div>
                    <div class="grid lg:grid-cols-12 gap-10 items-start">
                        <div class="lg:col-span-4 flex justify-center lg:mt-8">
                            <div class="w-32 h-32 lg:w-48 lg:h-48 bg-accent-100 rounded-3xl rotate-3 flex items-center justify-center text-accent-600 shadow-inner group-hover:-rotate-3 group-hover:-translate-y-2 transition-transform duration-500">
                                <svg class="w-16 h-16 lg:w-24 lg:h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                            </div>
                        </div>
                        <div class="lg:col-span-8">
                            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-accent-50 text-xs font-bold text-accent-700 uppercase tracking-widest mb-4">Pengembangan</div>
                            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6">Custom Software Development</h2>
                            <p class="text-lg text-slate-600 leading-relaxed mb-6">
                                Kami mengembangkan berbagai sistem dan aplikasi yang disesuaikan dengan kebutuhan operasional bisnis. Semua sistem dikembangkan dengan memperhatikan skalabilitas, keamanan data, dan kemudahan penggunaan sehingga dapat mendukung pertumbuhan bisnis dalam jangka panjang.
                            </p>
                            <div class="grid sm:grid-cols-2 gap-3">
                                @php
                                    $softwareTypes = [
                                        'Company Profile Website', 'Aplikasi Katalog Produk', 
                                        'Human Resource Management System (HR)', 'Point of Sale (POS)', 
                                        'Warehouse Management System', 'Enterprise Resource Planning (ERP)', 
                                        'Sistem Informasi Bisnis lainnya'
                                    ];
                                @endphp
                                @foreach($softwareTypes as $type)
                                    <div class="flex items-center gap-2">
                                        <svg class="w-5 h-5 text-accent-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span class="text-slate-700 font-medium">{{ $type }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Service 3: UI/UX & Product Design --}}
                <div class="bg-white rounded-[2rem] p-8 lg:p-12 shadow-sm border border-slate-100 hover:shadow-2xl hover:shadow-indigo-600/5 transition-all duration-500 overflow-hidden relative group" data-animate>
                    <div class="absolute bottom-0 right-0 w-64 h-64 bg-indigo-50 rounded-tl-full -z-10 group-hover:scale-110 transition-transform duration-700"></div>
                    <div class="grid lg:grid-cols-12 gap-10 items-center">
                        <div class="lg:col-span-4 lg:order-2 flex justify-center">
                            <div class="w-32 h-32 lg:w-48 lg:h-48 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 shadow-inner group-hover:-translate-y-2 transition-transform duration-500">
                                <svg class="w-16 h-16 lg:w-24 lg:h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                            </div>
                        </div>
                        <div class="lg:col-span-8 lg:order-1">
                            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-indigo-50 text-xs font-bold text-indigo-700 uppercase tracking-widest mb-4">Desain</div>
                            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6">UI/UX Design & Digital Product Design</h2>
                            <p class="text-lg text-slate-600 leading-relaxed mb-6">
                                Selain pengembangan sistem, kami juga menyediakan layanan desain produk digital untuk memastikan setiap aplikasi memiliki tampilan yang profesional, intuitif, dan mudah digunakan oleh pengguna. Pendekatan desain kami berfokus pada user experience, efisiensi penggunaan sistem, dan konsistensi visual.
                            </p>
                            <div class="grid sm:grid-cols-2 gap-4">
                                <div class="bg-slate-50 p-4 rounded-xl border border-slate-100 flex items-start gap-3">
                                    <div class="w-2 h-2 rounded-full bg-indigo-400 mt-2 shrink-0"></div>
                                    <span class="text-slate-700">UI/UX Design untuk aplikasi web dan mobile</span>
                                </div>
                                <div class="bg-slate-50 p-4 rounded-xl border border-slate-100 flex items-start gap-3">
                                    <div class="w-2 h-2 rounded-full bg-indigo-400 mt-2 shrink-0"></div>
                                    <span class="text-slate-700">Desain antarmuka sistem bisnis</span>
                                </div>
                                <div class="bg-slate-50 p-4 rounded-xl border border-slate-100 flex items-start gap-3">
                                    <div class="w-2 h-2 rounded-full bg-indigo-400 mt-2 shrink-0"></div>
                                    <span class="text-slate-700">Desain dashboard dan sistem administrasi</span>
                                </div>
                                <div class="bg-slate-50 p-4 rounded-xl border border-slate-100 flex items-start gap-3">
                                    <div class="w-2 h-2 rounded-full bg-indigo-400 mt-2 shrink-0"></div>
                                    <span class="text-slate-700">Wireframe dan prototyping aplikasi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Service 4: Branding --}}
                <div class="bg-white rounded-[2rem] p-8 lg:p-12 shadow-sm border border-slate-100 hover:shadow-2xl hover:shadow-purple-600/5 transition-all duration-500 overflow-hidden relative group" data-animate>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-purple-50 rounded-tr-full -z-10 group-hover:scale-110 transition-transform duration-700"></div>
                    <div class="grid lg:grid-cols-12 gap-10 items-center">
                        <div class="lg:col-span-4 flex justify-center">
                            <div class="w-32 h-32 lg:w-48 lg:h-48 bg-purple-100 rounded-[2.5rem] -rotate-6 flex items-center justify-center text-purple-600 shadow-inner group-hover:rotate-6 group-hover:-translate-y-2 transition-transform duration-500">
                                <svg class="w-16 h-16 lg:w-24 lg:h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                        </div>
                        <div class="lg:col-span-8">
                            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-purple-50 text-xs font-bold text-purple-700 uppercase tracking-widest mb-4">Identitas</div>
                            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 mb-6">Branding & Digital Identity</h2>
                            <p class="text-lg text-slate-600 leading-relaxed mb-6">
                                Untuk mendukung pengembangan produk digital secara menyeluruh, kami juga menyediakan layanan branding dan identitas visual yang dapat digunakan oleh perusahaan maupun produk digital yang dikembangkan. Kami membantu bisnis membangun identitas digital yang kuat, profesional, dan mudah dikenali.
                            </p>
                            <div class="flex flex-wrap gap-3">
                                <span class="px-4 py-2 bg-purple-50 text-purple-700 rounded-lg text-sm font-medium border border-purple-100">Desain logo perusahaan/produk</span>
                                <span class="px-4 py-2 bg-purple-50 text-purple-700 rounded-lg text-sm font-medium border border-purple-100">Desain identitas visual brand</span>
                                <span class="px-4 py-2 bg-purple-50 text-purple-700 rounded-lg text-sm font-medium border border-purple-100">Desain tampilan aplikasi & website</span>
                                <span class="px-4 py-2 bg-purple-50 text-purple-700 rounded-lg text-sm font-medium border border-purple-100">Desain aset digital bisnis</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Service 5 & 6 Side by Side on Desktop --}}
                <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 w-full">
                    
                    {{-- Service 5: Migration --}}
                    <div class="bg-white rounded-[2rem] p-8 lg:p-10 shadow-sm border border-slate-100 hover:shadow-2xl hover:shadow-rose-600/5 transition-all duration-500 group flex flex-col h-full" data-animate>
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-rose-50 text-xs font-bold text-rose-700 uppercase tracking-widest mb-6 w-max border border-rose-100">Infrastruktur</div>
                        
                        <div class="w-20 h-20 bg-rose-100 rounded-2xl flex items-center justify-center text-rose-600 mb-6 group-hover:scale-110 transition-transform duration-500">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        </div>
                        
                        <h2 class="text-2xl font-extrabold text-slate-900 mb-4">System Migration & Modernization</h2>
                        <p class="text-slate-600 leading-relaxed mb-6 flex-grow">
                            Kami membantu perusahaan dalam melakukan migrasi dan modernisasi sistem, terutama bagi bisnis yang ingin meningkatkan performa teknologi yang sudah digunakan.
                        </p>
                        
                        <ul class="space-y-3 mt-auto">
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="text-sm font-medium text-slate-700">Migrasi aplikasi ke sistem baru</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="text-sm font-medium text-slate-700">Migrasi server dan infrastruktur</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="text-sm font-medium text-slate-700">Modernisasi aplikasi lama (legacy system)</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="text-sm font-medium text-slate-700">Optimalisasi performa & keamanan</span>
                            </li>
                        </ul>
                    </div>

                    {{-- Service 6: Server --}}
                    <div class="bg-white rounded-[2rem] p-8 lg:p-10 shadow-sm border border-slate-100 hover:shadow-2xl hover:shadow-teal-600/5 transition-all duration-500 group flex flex-col h-full" data-animate>
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-teal-50 text-xs font-bold text-teal-700 uppercase tracking-widest mb-6 w-max border border-teal-100">Manajemen</div>
                        
                        <div class="w-20 h-20 bg-teal-100 rounded-2xl flex items-center justify-center text-teal-600 mb-6 group-hover:scale-110 transition-transform duration-500">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01"/></svg>
                        </div>
                        
                        <h2 class="text-2xl font-extrabold text-slate-900 mb-4">Infrastruktur & Server Management</h2>
                        <p class="text-slate-600 leading-relaxed mb-6 flex-grow">
                            Sienative menyediakan layanan pengelolaan infrastruktur teknologi untuk memastikan sistem bisnis dapat berjalan secara stabil dan aman.
                        </p>
                        
                        <ul class="space-y-3 mt-auto">
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-teal-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-sm font-medium text-slate-700">Setup dan konfigurasi server</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-teal-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-sm font-medium text-slate-700">Deployment aplikasi</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-teal-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-sm font-medium text-slate-700">Cloud infrastructure management</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-teal-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-sm font-medium text-slate-700">Monitoring & maintenance sistem (Optimasi)</span>
                            </li>
                        </ul>
                    </div>

                </div>

            </div>
        </div>
    </section>
    
    {{-- Process --}}
    <div class="py-12 bg-white relative border-t border-slate-100">
        @include('sections.process')
    </div>

    {{-- CTA --}}
    <section class="py-24 bg-gradient-to-br from-slate-900 to-slate-800 relative overflow-hidden">
        <div class="absolute inset-0 dot-pattern opacity-10"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-primary-600/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10" data-animate>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-white mb-6">Siap Memulai Transformasi Bisnis Anda?</h2>
            <p class="text-base sm:text-lg text-slate-300 mb-10 max-w-2xl mx-auto font-light leading-relaxed">
                Mari berdiskusi mengenai tantangan bisnis yang Anda hadapi dan temukan solusi inovatif bersama ahli teknologi kami.
            </p>
            <a href="{{ route('contact') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-3 px-6 py-3 sm:px-8 sm:py-4 text-sm sm:text-base bg-primary-600 text-white font-bold rounded-2xl shadow-lg shadow-primary-600/30 hover:bg-primary-500 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                Konsultasi Proyek Sekarang
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </section>

@endsection
