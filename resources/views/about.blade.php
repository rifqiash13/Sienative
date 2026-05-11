@extends('layouts.app')

@section('title', 'Tentang Sienative Digital Indonesia - Konsultan IT & Transformasi Digital')
@section('meta-description', 'Perjalanan Sienative Digital Indonesia. Visi, misi, dan komitmen kami dalam membangun solusi teknologi yang efisien, modern, scalable, dan berkelanjutan untuk bisnis Anda.')
@section('meta-keywords', 'Tentang Sienative, IT Consultant Indonesia, Profil Sienative, Visi Misi Sienative')
@section('og-title', 'Perjalanan & Visi Sienative Digital Indonesia')
@section('og-description', 'Partner inovasi digital terpercaya. Temukan komitmen Sienative membangun sistem handal berorientasi pertumbuhan bisnis masa depan.')
@section('canonical', route('about'))

@section('content')
    {{-- Hero Section --}}
    <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
        <div class="absolute inset-0 dot-pattern opacity-10"></div>
        <div class="absolute top-20 right-20 w-72 h-72 bg-purple-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-80 h-80 bg-primary-600/10 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm text-xs font-medium text-purple-300 mb-6 border border-white/10 fade-in-up">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Profil Perusahaan
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white mb-4 fade-in-up delay-100">Lebih Dekat dengan <span class="gradient-text">Sienative</span></h1>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto fade-in-up delay-200">Mengetahui sejarah, nilai, visi misi, dan komitmen kami dalam membangun inovasi solusi digital untuk Indonesia.</p>
        </div>
    </section>

    {{-- Story Section / Perjalanan Sienative --}}
    <section class="py-20 lg:py-28 bg-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-primary-50/50 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div data-animate class="fade-in-up">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-50 text-xs font-medium text-primary-600 mb-6 border border-primary-100">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Perjalanan Kisah Kami
                    </div>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mb-6 leading-tight">
                        Transformasi Digital untuk <span class="gradient-text-blue">Bisnis Masa Depan</span>
                    </h2>
                    <div class="w-16 h-1.5 bg-gradient-to-r from-primary-600 to-primary-400 rounded-full mb-8"></div>
                    
                    <div class="prose prose-slate prose-lg max-w-none text-slate-600 leading-relaxed space-y-6">
                        <p>
                            <strong class="text-slate-900 font-bold">Sienative Digital Indonesia</strong> adalah perusahaan yang bergerak di bidang IT Consulting, Software Development, dan Digital Product Development yang berfokus pada penyediaan solusi teknologi untuk membantu bisnis berkembang dan bertransformasi secara digital.
                        </p>
                        <p>
                            Perjalanan Sienative dimulai pada tahun <strong class="text-slate-900">2022</strong> sebagai sebuah inisiatif independen yang menyediakan layanan pengembangan sistem, konsultasi teknologi, serta pembuatan solusi digital untuk berbagai kebutuhan bisnis. Seiring meningkatnya kebutuhan transformasi digital di berbagai sektor dan bertambahnya kepercayaan dari klien, pada tahun <strong class="text-slate-900">2026</strong> Sienative resmi berbadan hukum sebagai Perseroan Perorangan dengan nama <strong class="text-slate-900 border-b-2 border-primary-200">Sienative Digital Indonesia</strong>.
                        </p>
                        <p>
                            Sejak awal berdiri, Sienative memiliki komitmen untuk menjadi mitra teknologi terpercaya bagi bisnis dalam membangun, mengembangkan, dan mengoptimalkan sistem digital yang efisien, modern, dan berkelanjutan. <em class="text-primary-800 bg-primary-50 px-2 py-1 rounded not-italic font-medium">Kami percaya bahwa teknologi bukan hanya tentang membangun sistem, tetapi juga tentang menciptakan solusi digital yang mampu meningkatkan efisiensi, produktivitas, dan pengalaman pengguna dalam menjalankan bisnis.</em>
                        </p>
                    </div>
                </div>
                
                {{-- Decorative Image / Visual on Right --}}
                <div class="relative lg:pl-8" data-animate>
                    <div class="absolute inset-0 bg-gradient-to-tr from-primary-100 to-accent-100 rounded-[2.5rem] transform rotate-3 scale-105 -z-10"></div>
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Tim Sienative Digital Indonesia" class="rounded-[2rem] shadow-xl border border-white object-cover aspect-[4/3] w-full relative z-10 transition-transform hover:-translate-y-2 duration-700">
                    
                    {{-- Floating Badge --}}
                    <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl shadow-xl border border-slate-100 flex items-center gap-4 animate-bounce-slow z-20">
                        <div class="w-14 h-14 bg-gradient-to-br from-primary-500 to-primary-700 text-white rounded-xl flex items-center justify-center shadow-lg shadow-primary-500/30">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500 font-medium tracking-wide">Fokus Utama</p>
                            <p class="text-lg font-bold text-slate-900">Keberhasilan Klien</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Commitment Section --}}
    <section class="py-24 bg-slate-50 relative border-t border-slate-200">
        <div class="absolute top-1/2 left-0 w-64 h-64 bg-accent-600/5 rounded-full blur-3xl -translate-y-1/2 -translate-x-1/2"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-20" data-animate>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-accent-50 text-xs font-medium text-accent-700 mb-6 border border-accent-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                    Komitmen Sienative
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mb-6 leading-tight">Membangun Sistem yang <span class="gradient-text">Memberi Dampak Nyata</span></h2>
                <p class="text-lg text-slate-600 leading-relaxed">
                    Kami percaya bahwa keberhasilan sebuah sistem tidak hanya ditentukan oleh teknologi yang digunakan, tetapi juga oleh bagaimana sistem tersebut mampu mendukung proses bisnis secara efektif dan memberikan pengalaman terbaik bagi penggunanya.
                </p>
                <p class="text-lg text-slate-600 mt-4 leading-relaxed font-medium">
                    Oleh karena itu, setiap solusi yang kami bangun selalu berfokus pada:
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                {{-- Commit Cards --}}
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-2xl hover:shadow-primary-600/5 hover:-translate-y-2 transition-all duration-300 group" data-animate>
                    <div class="w-16 h-16 bg-primary-50 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500 group-hover:bg-primary-600">
                        <svg class="w-8 h-8 text-primary-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Efisiensi Operasional Bisnis</h3>
                    <p class="text-slate-600 leading-relaxed">Merampingkan alur kerja agar bisnis Anda dapat berjalan lebih cepat, efisien, dan menghemat sumber daya secara signifikan untuk mencapai produktivitas maksimal.</p>
                </div>
                
                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-2xl hover:shadow-accent-600/5 hover:-translate-y-2 transition-all duration-300 group" data-animate>
                    <div class="w-16 h-16 bg-accent-50 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500 group-hover:bg-accent-600">
                        <svg class="w-8 h-8 text-accent-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Desain Sistem Mudah Digunakan</h3>
                    <p class="text-slate-600 leading-relaxed">Memprioritaskan UI/UX yang modern dan intuitif sehingga setiap level pengguna dapat mengoperasikan sistem dan beradaptasi tanpa perlu pelatihan yang rumit dan panjang.</p>
                </div>

                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-2xl hover:shadow-indigo-600/5 hover:-translate-y-2 transition-all duration-300 group" data-animate>
                    <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500 group-hover:bg-indigo-600">
                        <svg class="w-8 h-8 text-indigo-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Teknologi Scalable & Modern</h3>
                    <p class="text-slate-600 leading-relaxed">Sistem dibangun dengan stack dan arsitektur IT terkini agar tetap berkinerja tinggi, relevan, serta siap tumbuh dan meluas menampung lalu lintas seiring perkembangan bisnis.</p>
                </div>

                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-2xl hover:shadow-rose-600/5 hover:-translate-y-2 transition-all duration-300 group lg:col-start-2" data-animate>
                    <div class="w-16 h-16 bg-rose-50 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500 group-hover:bg-rose-600">
                        <svg class="w-8 h-8 text-rose-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Keamanan Data & Stabilitas</h3>
                    <p class="text-slate-600 leading-relaxed">Menjamin perlindungan penuh atas integritas data perusahaan dan pelanggan, meminimalisir celah kebocoran, serta menjaga stabilitas operasional sistem dengan SLA terbaik.</p>
                </div>

                <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-2xl hover:shadow-teal-600/5 hover:-translate-y-2 transition-all duration-300 group" data-animate>
                    <div class="w-16 h-16 bg-teal-50 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500 group-hover:bg-teal-600">
                        <svg class="w-8 h-8 text-teal-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-4">Dukungan Teknis Berkelanjutan</h3>
                    <p class="text-slate-600 leading-relaxed">Menyediakan layanan pemeliharaan rutin, pendampingan pasca-rilis, dan dukungan purna jual untuk memastikan kelancaran operasional IT Anda dalam jangka panjang.</p>
                </div>
                
            </div>
            
            <div class="mt-16 text-center max-w-4xl mx-auto" data-animate>
                <div class="bg-gradient-to-r from-primary-600 via-primary-500 to-accent-500 p-[1px] rounded-[2rem] shadow-xl overflow-hidden">
                    <div class="bg-white p-8 sm:p-10 rounded-[2rem] flex flex-col md:flex-row items-center gap-8 justify-between">
                        <div class="text-left">
                            <h3 class="text-2xl font-bold text-slate-900 mb-2">Partner IT Jangka Panjang</h3>
                            <p class="text-slate-600">Dengan pengalaman pengembangan multisektoral, kami berkomitmen menjadi partner teknologi andalan perusahaan di Indonesia.</p>
                        </div>
                        <div class="shrink-0">
                            <a href="{{ route('contact') }}" class="inline-flex w-full sm:w-auto items-center justify-center px-6 py-3 sm:px-8 sm:py-3.5 text-sm sm:text-base bg-slate-900 text-white font-bold rounded-xl hover:bg-primary-600 transition-colors shadow-lg">Diskusikan Proyek</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    {{-- Vision & Mission --}}
    <section class="py-24 bg-white relative border-t border-slate-100 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 lg:gap-24 items-center">
                {{-- Vision --}}
                <div data-animate class="relative">
                    <div class="absolute inset-0 bg-primary-600 rounded-[3rem] transform -rotate-3 scale-[1.02] opacity-10"></div>
                    <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-[3rem] p-10 sm:p-14 relative overflow-hidden shadow-2xl">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-primary-500/20 rounded-full blur-3xl -mr-20 -mt-20"></div>
                        <div class="absolute bottom-0 left-0 w-48 h-48 bg-accent-500/20 rounded-full blur-2xl -ml-16 -mb-16"></div>
                        
                        <div class="relative z-10">
                            <div class="w-16 h-16 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center text-white mb-8 border border-white/20">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </div>
                            <h2 class="text-2xl sm:text-4xl font-extrabold text-white mb-6">Visi Perusahaan</h2>
                            <p class="text-xl sm:text-2xl text-slate-300 leading-relaxed font-light">
                                "Menjadi perusahaan IT Consultant dan Digital Product Developer terpercaya yang membantu bisnis di Indonesia bertransformasi secara digital melalui solusi teknologi yang inovatif, efisien, dan berkelanjutan."
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Mission --}}
                <div data-animate class="pl-0 lg:pl-6">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-100 text-xs font-medium text-slate-600 mb-6 border border-slate-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Roadmap Kami
                    </div>
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mb-10 leading-tight">Misi Menuju Keunggulan <span class="gradient-text">Inovasi Digital</span></h2>
                    
                    <div class="space-y-8">
                        <div class="flex gap-6 group">
                            <div class="shrink-0 flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full border-2 border-primary-200 bg-primary-50 text-primary-600 flex items-center justify-center font-bold text-lg group-hover:bg-primary-600 group-hover:border-primary-600 group-hover:text-white transition-all duration-300 shadow-sm relative z-10">1</div>
                                <div class="w-px h-full bg-slate-200 flex-1 my-2 group-last:hidden"></div>
                            </div>
                            <div class="pb-6">
                                <h4 class="text-xl font-bold text-slate-900 mb-2">Adopsi Teknologi Terukur</h4>
                                <p class="text-slate-600 leading-relaxed">Membantu bisnis mengadopsi teknologi modern melalui pemetaan solusi sistem yang tepat guna, efisien, dan mudah diimplementasikan.</p>
                            </div>
                        </div>
                        
                        <div class="flex gap-6 group">
                            <div class="shrink-0 flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full border-2 border-primary-200 bg-primary-50 text-primary-600 flex items-center justify-center font-bold text-lg group-hover:bg-primary-600 group-hover:border-primary-600 group-hover:text-white transition-all duration-300 shadow-sm relative z-10">2</div>
                                <div class="w-px h-full bg-slate-200 flex-1 my-2 group-last:hidden"></div>
                            </div>
                            <div class="pb-6">
                                <h4 class="text-xl font-bold text-slate-900 mb-2">Sistem Scalable & Aman</h4>
                                <p class="text-slate-600 leading-relaxed">Mengembangkan dan mengelola arsitektur perangkat lunak maupun sistem digital berskala tinggi yang aman, handal, dan berkinerja maksimal.</p>
                            </div>
                        </div>

                        <div class="flex gap-6 group">
                            <div class="shrink-0 flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full border-2 border-primary-200 bg-primary-50 text-primary-600 flex items-center justify-center font-bold text-lg group-hover:bg-primary-600 group-hover:border-primary-600 group-hover:text-white transition-all duration-300 shadow-sm relative z-10">3</div>
                                <div class="w-px h-full bg-slate-200 flex-1 my-2 group-last:hidden"></div>
                            </div>
                            <div class="pb-6">
                                <h4 class="text-xl font-bold text-slate-900 mb-2">Desain Berpusat Pada Pengguna</h4>
                                <p class="text-slate-600 leading-relaxed">Menghadirkan desain antarmuka produk digital bertaraf global yang modern dan fokus sepenuhnya pada kenyamanan optimal pengalaman pengguna.</p>
                            </div>
                        </div>

                        <div class="flex gap-6 group">
                            <div class="shrink-0 flex flex-col items-center">
                                <div class="w-12 h-12 rounded-full border-2 border-primary-200 bg-primary-50 text-primary-600 flex items-center justify-center font-bold text-lg group-hover:bg-primary-600 group-hover:border-primary-600 group-hover:text-white transition-all duration-300 shadow-sm relative z-10">4</div>
                                <div class="w-px h-full bg-slate-200 flex-1 my-2 group-last:hidden"></div>
                            </div>
                            <div>
                                <h4 class="text-xl font-bold text-slate-900 mb-2">Layanan Profesional Inovatif</h4>
                                <p class="text-slate-600 leading-relaxed">Memberikan layanan penyelesaian masalah teknologi secara komprehensif, cepat tanggap, proaktif, dan selalu berinovasi untuk setiap klien setia perusahaan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-20 bg-slate-50 border-t border-slate-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-animate>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-4">Ingin Mengetahui Tim di Balik Sienative?</h2>
            <p class="text-slate-500 mb-8 max-w-xl mx-auto">Lihat siapa saja talenta dan profesional hebat yang mendedikasikan ilmunya, atau jadilah salah satu dari tim revolusioner kami.</p>
            <a href="{{ route('team') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-2 px-6 py-3 sm:px-8 sm:py-3.5 text-sm sm:text-base bg-primary-600 text-white font-bold rounded-2xl shadow-lg shadow-primary-500/30 hover:bg-primary-500 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                Lihat Tim Kami
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </a>
        </div>
    </section>

@endsection
