@php
    $contactEmail = \App\Models\Setting::get('contact_email', 'support@sienative.id]');
    $contactPhone = \App\Models\Setting::get('contact_phone', '+62 812 3456 7890');
    $contactAddress = \App\Models\Setting::get('contact_address', 'Tangerang, Indonesia');
    $companyDesc = \App\Models\Setting::get('company_description', 'Konsultan IT & penyedia solusi SaaS ERP terpercaya untuk transformasi digital bisnis Indonesia.');
    $socialTwitter = \App\Models\Setting::get('social_twitter', '#');
    $socialGithub = \App\Models\Setting::get('social_github', '#');
    $socialLinkedin = \App\Models\Setting::get('social_linkedin', '#');
    $waNumber = \App\Models\Setting::get('contact_whatsapp', '6281234567890');
@endphp

<footer class="relative bg-slate-900 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 sm:gap-12">
            {{-- Brand --}}
            <div class="lg:col-span-1">
                <a href="#hero" class="flex items-center gap-3 mb-6">
                    @php
                        $companyLogo = \App\Models\Setting::get('company_logo');
                        $companyName = \App\Models\Setting::get('company_name', 'Sienative Digital Indonesia');
                        $nameParts = explode(' ', $companyName, 2);
                        $firstName = $nameParts[0] ?? 'Sienative';
                        $restName = $nameParts[1] ?? 'Digital Indonesia';
                        $initial = strtoupper(substr($firstName, 0, 1));
                    @endphp
                    
                    @if($companyLogo)
                        <img src="{{ (\Illuminate\Support\Str::startsWith($companyLogo, 'data:') || \Illuminate\Support\Str::startsWith($companyLogo, 'uploads/')) ? asset($companyLogo) : asset('storage/' . $companyLogo) }}" alt="{{ $companyName }}" class="h-10 object-contain drop-shadow-md shrink-0">
                    @else
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center shrink-0">
                            <span class="text-white font-bold text-lg">{{ $initial }}</span>
                        </div>
                    @endif
                    <div>
                        <span class="text-lg font-bold text-white tracking-tight">{{ $firstName }}</span>
                        <span class="block text-[10px] text-primary-400 -mt-1 tracking-widest uppercase">{{ $restName }}</span>
                    </div>
                </a>
                <p class="text-slate-400 text-sm leading-relaxed mb-6">{{ $companyDesc }}</p>
                <div class="flex flex-wrap gap-3">
                    @if($socialTwitter)
                    <a href="{{ $socialTwitter }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-primary-600 flex items-center justify-center text-slate-400 hover:text-white transition-all duration-300">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                    @endif
                    @if($socialGithub)
                    <a href="{{ $socialGithub }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-primary-600 flex items-center justify-center text-slate-400 hover:text-white transition-all duration-300">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                    </a>
                    @endif
                    @if($socialLinkedin)
                    <a href="{{ $socialLinkedin }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-primary-600 flex items-center justify-center text-slate-400 hover:text-white transition-all duration-300">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                    </a>
                    @endif
                    @if($waNumber)
                    <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-lg bg-white/5 hover:bg-[#25D366] flex items-center justify-center text-slate-400 hover:text-white transition-all duration-300">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </a>
                    @endif
                </div>
            </div>

            {{-- Links --}}
            <div>
                <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-5">Layanan</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('services') }}" class="text-sm text-slate-400 hover:text-primary-400 transition">IT Consulting</a></li>
                    <li><a href="{{ route('services') }}" class="text-sm text-slate-400 hover:text-primary-400 transition">Software Development</a></li>
                    <li><a href="{{ route('services') }}" class="text-sm text-slate-400 hover:text-primary-400 transition">System Integration</a></li>
                    <li><a href="{{ route('services') }}" class="text-sm text-slate-400 hover:text-primary-400 transition">Cloud Solutions</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-5">Perusahaan</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('about') }}" class="text-sm text-slate-400 hover:text-primary-400 transition">Tentang Kami</a></li>
                    <li><a href="{{ route('team') }}" class="text-sm text-slate-400 hover:text-primary-400 transition">Tim Kami</a></li>
                    <li><a href="{{ route('services') }}" class="text-sm text-slate-400 hover:text-primary-400 transition">Layanan</a></li>
                    <li><a href="{{ route('products') }}" class="text-sm text-slate-400 hover:text-primary-400 transition">Produk</a></li>
                    <li><a href="{{ route('portfolio') }}" class="text-sm text-slate-400 hover:text-primary-400 transition">Portfolio</a></li>
                    <li><a href="{{ route('blog.index') }}" class="text-sm text-slate-400 hover:text-primary-400 transition">Blog</a></li>
                    <li><a href="{{ route('contact') }}" class="text-sm text-slate-400 hover:text-primary-400 transition">Hubungi Kami</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-5">Kontak</h4>
                <ul class="space-y-3">
                    <li class="flex items-start gap-3">
                        <svg class="w-4 h-4 mt-0.5 text-primary-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="text-sm text-slate-400">{{ $contactAddress }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-4 h-4 mt-0.5 text-primary-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span class="text-sm text-slate-400">{{ $contactEmail }}</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-4 h-4 mt-0.5 text-primary-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span class="text-sm text-slate-400">{{ $contactPhone }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-10 sm:mt-14 pt-8 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
            <p class="text-sm text-slate-500">&copy; {{ date('Y') }} {{ \App\Models\Setting::get('company_name', 'Sienative Digital Indonesia') }}. All rights reserved.</p>
        </div>
    </div>
</footer>
