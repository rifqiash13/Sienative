{{-- Hero Section --}}
<section id="hero" class="relative min-h-screen flex items-center overflow-hidden">
    {{-- Background --}}
    <div class="absolute inset-0 hero-gradient"></div>
    <div class="absolute inset-0 dot-pattern opacity-40"></div>

    {{-- Decorative orbs --}}
    <div class="absolute top-20 right-10 w-72 h-72 bg-primary-200/40 rounded-full blur-3xl animate-float"></div>
    <div class="absolute bottom-20 left-10 w-96 h-96 bg-primary-100/50 rounded-full blur-3xl animate-float-delayed"></div>
    <div class="absolute top-1/2 left-1/3 w-64 h-64 bg-accent-200/30 rounded-full blur-3xl animate-float-slow"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            {{-- Text --}}
            <div>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-100 text-xs font-medium text-primary-700 mb-8 fade-in-up border border-primary-200">
                    <span class="w-2 h-2 rounded-full bg-accent-500 animate-pulse"></span>
                    {{ \App\Models\Setting::get('company_tagline', 'IT Consultant & SaaS ERP Solutions') }}
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold leading-tight mb-4 sm:mb-6 fade-in-up delay-100 text-slate-900">
                    @php
                        $heroTitle = \App\Models\Setting::get('hero_title', 'Transformasi Digital *Bisnis Anda* Bersama Kami');
                        // Escape first for security, then replace *word* with gradient span
                        $heroTitle = e($heroTitle);
                        $heroTitle = preg_replace('/\*([^\*]+)\*/', '<span class="gradient-text block">$1</span>', $heroTitle);
                    @endphp
                    {!! nl2br($heroTitle) !!}
                </h1>

                <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl mb-8 sm:mb-10 fade-in-up delay-200">
                    {{ \App\Models\Setting::get('hero_subtitle', 'Sienative Digital Indonesia menghadirkan solusi IT consulting dan produk SaaS ERP yang dirancang untuk meningkatkan efisiensi dan mendorong pertumbuhan bisnis Anda.') }}
                </p>

                <div class="flex flex-col sm:flex-row flex-wrap gap-3 sm:gap-4 fade-in-up delay-300">
                    <a href="#contact" class="group w-full sm:w-auto justify-center inline-flex items-center gap-2 px-6 py-3 sm:px-8 sm:py-4 text-sm sm:text-base bg-gradient-to-r from-primary-600 to-primary-500 text-white font-semibold rounded-2xl shadow-xl shadow-primary-600/20 hover:shadow-primary-500/40 hover:scale-105 transition-all duration-300">
                        Konsultasi Gratis
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="#products" class="w-full sm:w-auto justify-center inline-flex items-center gap-2 px-6 py-3 sm:px-8 sm:py-4 text-sm sm:text-base bg-white text-slate-700 font-semibold rounded-2xl border border-slate-200 hover:border-primary-300 hover:text-primary-600 shadow-sm hover:shadow-md transition-all duration-300">
                        Lihat Produk
                    </a>
                </div>
            </div>

            {{-- Hero visual --}}
            <div class="hidden lg:flex justify-center">
                <div class="relative">
                    <div class="light-card rounded-3xl p-6 w-[420px] fade-in-up delay-300">
                        <div class="flex items-center gap-2 mb-4">
                            <div class="w-3 h-3 rounded-full bg-red-400"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                            <div class="w-3 h-3 rounded-full bg-green-400"></div>
                        </div>
                        <div class="space-y-3">
                            <div class="h-4 bg-slate-100 rounded-lg w-3/4"></div>
                            <div class="h-4 bg-slate-100 rounded-lg w-1/2"></div>
                            <div class="grid grid-cols-3 gap-3 mt-6">
                                <div class="bg-primary-50 rounded-xl p-4 text-center border border-primary-100">
                                    <div class="text-2xl font-bold text-primary-600">98%</div>
                                    <div class="text-[10px] text-slate-500 mt-1">Uptime</div>
                                </div>
                                <div class="bg-accent-50 rounded-xl p-4 text-center border border-accent-100">
                                    <div class="text-2xl font-bold text-accent-600">2.5x</div>
                                    <div class="text-[10px] text-slate-500 mt-1">Growth</div>
                                </div>
                                <div class="bg-purple-50 rounded-xl p-4 text-center border border-purple-100">
                                    <div class="text-2xl font-bold text-purple-600">50+</div>
                                    <div class="text-[10px] text-slate-500 mt-1">Clients</div>
                                </div>
                            </div>
                            <div class="mt-4 space-y-2">
                                <div class="flex items-center gap-3">
                                    <div class="w-full bg-slate-100 rounded-full h-2"><div class="bg-primary-500 h-2 rounded-full" style="width:85%"></div></div>
                                    <span class="text-xs text-slate-500 w-10">85%</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="w-full bg-slate-100 rounded-full h-2"><div class="bg-accent-500 h-2 rounded-full" style="width:72%"></div></div>
                                    <span class="text-xs text-slate-500 w-10">72%</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="w-full bg-slate-100 rounded-full h-2"><div class="bg-purple-500 h-2 rounded-full" style="width:93%"></div></div>
                                    <span class="text-xs text-slate-500 w-10">93%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Floating card --}}
                    <div class="absolute -bottom-6 -left-10 light-card rounded-2xl p-4 animate-float-delayed pulse-glow">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-accent-100 flex items-center justify-center">
                                <svg class="w-5 h-5 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            </div>
                            <div>
                                <div class="text-xs text-slate-500">Revenue Growth</div>
                                <div class="text-sm font-bold text-accent-600">+127%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-2 text-slate-400">
        <span class="text-xs tracking-widest uppercase">Scroll</span>
        <div class="w-5 h-8 border-2 border-slate-300 rounded-full flex justify-center pt-1.5">
            <div class="w-1 h-2 bg-primary-500 rounded-full animate-bounce"></div>
        </div>
    </div>
</section>
