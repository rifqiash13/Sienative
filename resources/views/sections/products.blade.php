{{-- Products Section --}}
<section id="products" class="relative py-24 lg:py-32 overflow-hidden bg-white">
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-primary-100/30 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16" data-animate>
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-accent-50 text-xs font-medium text-accent-600 mb-6 border border-accent-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Produk SaaS ERP
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-4">Produk <span class="gradient-text">Unggulan</span> Kami</h2>
            <div class="section-line mx-auto mb-6"></div>
            <p class="text-slate-500">Solusi ERP berbasis cloud yang siap membantu operasional bisnis Anda dari ujung ke ujung.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($products as $product)
                <div class="group relative light-card rounded-3xl p-8 card-hover overflow-hidden" data-animate>
                    <div class="absolute inset-0 bg-gradient-to-br from-{{ $product->color }}-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="relative">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-{{ $product->color }}-500 to-{{ $product->color }}-700 flex items-center justify-center mb-6 shadow-lg shadow-{{ $product->color }}-500/20 group-hover:scale-110 transition-transform duration-300">
                            @if($product->icon)
                                {!! $product->icon !!}
                            @else
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            @endif
                        </div>
                        <h3 class="text-xl font-bold text-slate-800 mb-3">{{ $product->title }}</h3>
                        <p class="text-sm text-slate-500 leading-relaxed mb-6">{{ $product->description }}</p>
                        @if($product->features && count($product->features) > 0)
                            <ul class="space-y-2 mb-6">
                                @foreach($product->features as $feature)
                                    <li class="flex items-center gap-2 text-xs text-slate-600">
                                        <svg class="w-4 h-4 text-accent-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                        <a href="#contact" class="inline-flex items-center gap-2 text-sm font-medium text-{{ $product->color }}-600 hover:text-{{ $product->color }}-500 transition group/link">
                            Pelajari Lebih Lanjut
                            <svg class="w-4 h-4 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
            @empty
                {{-- Fallback static products --}}
                @php
                    $staticProducts = [
                        ['title' => 'ERP System', 'color' => 'primary', 'desc' => 'Sistem ERP terintegrasi untuk mengelola seluruh proses bisnis — dari keuangan, SDM, hingga supply chain dalam satu platform.', 'features' => ['Multi-company & Multi-branch', 'Real-time Dashboard & Report', 'Role-based Access Control'], 'icon' => '<svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>'],
                        ['title' => 'Point of Sale (POS)', 'color' => 'accent', 'desc' => 'Sistem kasir modern yang cepat, intuitif, dan terintegrasi dengan inventory untuk pengalaman transaksi yang optimal.', 'features' => ['Multi-payment Support', 'Offline Mode Ready', 'Receipt & Invoice Printing'], 'icon' => '<svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>'],
                        ['title' => 'Warehouse Management', 'color' => 'purple', 'desc' => 'Kelola gudang Anda secara efisien dengan tracking real-time, barcode scanning, dan automated stock alerts.', 'features' => ['Barcode & QR Code Scanning', 'Multi-warehouse Support', 'Automated Stock Alerts'], 'icon' => '<svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>'],
                    ];
                @endphp
                @foreach($staticProducts as $sp)
                    <div class="group relative light-card rounded-3xl p-8 card-hover overflow-hidden" data-animate>
                        <div class="absolute inset-0 bg-gradient-to-br from-{{ $sp['color'] }}-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative">
                            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-{{ $sp['color'] }}-500 to-{{ $sp['color'] }}-700 flex items-center justify-center mb-6 shadow-lg shadow-{{ $sp['color'] }}-500/20 group-hover:scale-110 transition-transform duration-300">
                                {!! $sp['icon'] !!}
                            </div>
                            <h3 class="text-xl font-bold text-slate-800 mb-3">{{ $sp['title'] }}</h3>
                            <p class="text-sm text-slate-500 leading-relaxed mb-6">{{ $sp['desc'] }}</p>
                            <ul class="space-y-2 mb-6">
                                @foreach($sp['features'] as $f)
                                    <li class="flex items-center gap-2 text-xs text-slate-600"><svg class="w-4 h-4 text-accent-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>{{ $f }}</li>
                                @endforeach
                            </ul>
                            <a href="#contact" class="inline-flex items-center gap-2 text-sm font-medium text-{{ $sp['color'] }}-600 hover:text-{{ $sp['color'] }}-500 transition group/link">
                                Pelajari Lebih Lanjut
                                <svg class="w-4 h-4 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>

        @if(request()->routeIs('home'))
            <div class="mt-12 text-center" data-animate>
                <a href="{{ route('products') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-slate-800 font-bold rounded-xl shadow-sm border border-slate-200 hover:bg-slate-50 hover:shadow transition-all duration-300">
                    Lihat Semua Produk
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        @endif
    </div>
</section>
