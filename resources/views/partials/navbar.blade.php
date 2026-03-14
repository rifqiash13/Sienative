@php
    $isDarkHeader = request()->routeIs('blog.index') || request()->routeIs('about') || request()->routeIs('services') || request()->routeIs('products') || request()->routeIs('contact') || request()->routeIs('portfolio') || request()->routeIs('team');
    $textColor = $isDarkHeader ? 'text-white/90' : 'text-slate-600';
    $hoverColor = $isDarkHeader ? 'hover:text-white' : 'hover:text-primary-600';
    $activeColor = $isDarkHeader ? 'bg-white/10 text-white font-semibold' : 'bg-primary-50 text-primary-600 font-semibold';
    $logoColor = $isDarkHeader ? 'text-white' : 'text-slate-800';
    $logoSubColor = $isDarkHeader ? 'text-primary-300' : 'text-primary-600';
@endphp

<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-transparent transition-all duration-500 backdrop-blur-md" data-dark-header="{{ $isDarkHeader ? 'true' : 'false' }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center shadow-lg shadow-primary-500/20 group-hover:shadow-primary-500/40 transition-shadow">
                    <span class="text-white font-bold text-lg">S</span>
                </div>
                <div>
                    <span id="logo-text" class="text-lg font-bold {{ $logoColor }} tracking-tight transition-colors">Sienative</span>
                    <span id="logo-subtext" class="block text-[10px] {{ $logoSubColor }} -mt-1 tracking-widest uppercase transition-colors">Digital Indonesia</span>
                </div>
            </a>

            {{-- Desktop Menu --}}
            <div class="hidden md:flex items-center gap-1 nav-links">
                <a href="{{ route('home') }}" class="px-4 py-2 text-sm {{ $textColor }} {{ $hoverColor }} rounded-lg {{ request()->routeIs('home') ? $activeColor : 'hover:bg-white/10 transition-all duration-300' }}">Beranda</a>
                <a href="{{ route('about') }}" class="px-4 py-2 text-sm {{ $textColor }} {{ $hoverColor }} rounded-lg {{ request()->routeIs('about') ? $activeColor : 'hover:bg-white/10 transition-all duration-300' }}">Tentang</a>
                <a href="{{ route('services') }}" class="px-4 py-2 text-sm {{ $textColor }} {{ $hoverColor }} rounded-lg {{ request()->routeIs('services') ? $activeColor : 'hover:bg-white/10 transition-all duration-300' }}">Layanan</a>
                <a href="{{ route('products') }}" class="px-4 py-2 text-sm {{ $textColor }} {{ $hoverColor }} rounded-lg {{ request()->routeIs('products') ? $activeColor : 'hover:bg-white/10 transition-all duration-300' }}">Produk</a>
                <a href="{{ route('portfolio') }}" class="px-4 py-2 text-sm {{ $textColor }} {{ $hoverColor }} rounded-lg {{ request()->routeIs('portfolio') ? $activeColor : 'hover:bg-white/10 transition-all duration-300' }}">Portfolio</a>
                <a href="{{ route('team') }}" class="px-4 py-2 text-sm {{ $textColor }} {{ $hoverColor }} rounded-lg {{ request()->routeIs('team') ? $activeColor : 'hover:bg-white/10 transition-all duration-300' }}">Tim Kami</a>
                <a href="{{ route('blog.index') }}" class="px-4 py-2 text-sm {{ $textColor }} {{ $hoverColor }} rounded-lg {{ request()->routeIs('blog.*') ? $activeColor : 'hover:bg-white/10 transition-all duration-300' }}">Blog</a>
                <a href="{{ route('contact') }}" class="ml-4 px-6 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-primary-600 to-primary-500 rounded-xl hover:from-primary-500 hover:to-primary-400 transition-all duration-300 shadow-lg shadow-primary-600/20 hover:shadow-primary-500/30 border border-white/10">
                    Hubungi Kami
                </a>
            </div>

            {{-- Mobile Menu Button --}}
            <button id="mobile-menu-btn" class="md:hidden p-2 {{ $textColor }} {{ $hoverColor }} rounded-lg hover:bg-white/10 transition">
                <svg id="menu-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden md:hidden pb-6 space-y-1 bg-white/95 rounded-2xl px-2 mt-2 shadow-lg border border-slate-100">
            <a href="#hero" class="block px-4 py-3 text-slate-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition">Beranda</a>
            <a href="#about" class="block px-4 py-3 text-slate-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition">Tentang</a>
            <a href="#services" class="block px-4 py-3 text-slate-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition">Layanan</a>
            <a href="#products" class="block px-4 py-3 text-slate-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition">Produk</a>
            <a href="#testimonials" class="block px-4 py-3 text-slate-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition">Testimoni</a>
            <a href="{{ route('portfolio') }}" class="block px-4 py-3 text-slate-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition">Portfolio</a>
            <a href="#faq" class="block px-4 py-3 text-slate-600 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition">FAQ</a>
            <a href="#contact" class="block mt-2 px-4 py-3 text-center font-semibold text-white bg-gradient-to-r from-primary-600 to-primary-500 rounded-xl">Hubungi Kami</a>
        </div>
    </div>
</nav>

