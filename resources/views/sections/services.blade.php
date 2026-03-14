{{-- Services Section --}}
<section id="services" class="relative py-24 lg:py-32 overflow-hidden bg-slate-50">
    <div class="absolute inset-0 dot-pattern opacity-30"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="text-center max-w-2xl mx-auto mb-16" data-animate>
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-50 text-xs font-medium text-primary-600 mb-6 border border-primary-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                Layanan Kami
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-4">Solusi IT yang <span class="gradient-text-blue">Komprehensif</span></h2>
            <div class="section-line mx-auto mb-6"></div>
            <p class="text-slate-500">Kami menyediakan berbagai layanan IT yang dirancang untuk membantu bisnis Anda berkembang di era digital.</p>
        </div>

        {{-- Cards --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($services as $service)
                <div class="light-card rounded-2xl p-6 card-hover group" data-animate>
                    <div class="w-14 h-14 rounded-2xl bg-{{ $service->color }}-50 border border-{{ $service->color }}-100 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-{{ $service->color }}-100 transition-all duration-300">
                        @if($service->icon)
                            {!! $service->icon !!}
                        @else
                            <svg class="w-7 h-7 text-{{ $service->color }}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                        @endif
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 mb-3">{{ $service->title }}</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">{{ $service->description }}</p>
                </div>
            @empty
                {{-- Fallback static services --}}
                @php
                    $staticServices = [
                        ['title' => 'IT Consulting', 'desc' => 'Konsultasi strategis IT untuk membantu Anda membuat keputusan teknologi yang tepat dan efisien.', 'color' => 'primary', 'icon' => '<svg class="w-7 h-7 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>'],
                        ['title' => 'Software Development', 'desc' => 'Pengembangan software custom sesuai kebutuhan bisnis, dari web hingga mobile application.', 'color' => 'accent', 'icon' => '<svg class="w-7 h-7 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>'],
                        ['title' => 'System Integration', 'desc' => 'Integrasi sistem yang seamless antar platform untuk operasional bisnis yang lebih efisien.', 'color' => 'purple', 'icon' => '<svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>'],
                        ['title' => 'Cloud Solutions', 'desc' => 'Migrasi dan manajemen cloud yang aman, skalabel, dan hemat biaya untuk bisnis Anda.', 'color' => 'amber', 'icon' => '<svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>'],
                    ];
                @endphp
                @foreach($staticServices as $ss)
                    <div class="light-card rounded-2xl p-6 card-hover group" data-animate>
                        <div class="w-14 h-14 rounded-2xl bg-{{ $ss['color'] }}-50 border border-{{ $ss['color'] }}-100 flex items-center justify-center mb-5 group-hover:scale-110 group-hover:bg-{{ $ss['color'] }}-100 transition-all duration-300">
                            {!! $ss['icon'] !!}
                        </div>
                        <h3 class="text-lg font-bold text-slate-800 mb-3">{{ $ss['title'] }}</h3>
                        <p class="text-sm text-slate-500 leading-relaxed">{{ $ss['desc'] }}</p>
                    </div>
                @endforeach
            @endforelse
        </div>

        @if(request()->routeIs('home'))
            <div class="mt-12 text-center" data-animate>
                <a href="{{ route('services') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-primary-600 font-bold rounded-xl shadow-sm border border-slate-200 hover:bg-slate-50 hover:shadow transition-all duration-300">
                    Lihat Semua Layanan
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        @endif
    </div>
</section>
