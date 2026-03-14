{{-- Testimonials Section --}}
<section id="testimonials" class="relative py-24 lg:py-32 overflow-hidden bg-white">
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary-100/30 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16" data-animate>
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-accent-50 text-xs font-medium text-accent-600 mb-6 border border-accent-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                Testimoni
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-4">Apa Kata <span class="gradient-text-blue">Klien Kami</span></h2>
            <div class="section-line mx-auto mb-6"></div>
            <p class="text-slate-500">Dengarkan pengalaman para klien yang telah mempercayakan solusi digital mereka kepada kami.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @forelse($testimonials as $testimonial)
                @php
                    $colors = ['primary', 'accent', 'purple', 'amber', 'indigo'];
                    $color = $colors[$loop->index % count($colors)];
                @endphp
                <div class="light-card rounded-3xl p-8 card-hover" data-animate>
                    <div class="flex gap-1 mb-4">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-5 h-5 {{ $i <= $testimonial->rating ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-slate-600 leading-relaxed mb-6 text-sm italic">"{{ $testimonial->content }}"</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-{{ $color }}-100 flex items-center justify-center">
                            <span class="text-{{ $color }}-600 font-bold text-sm">{{ strtoupper(substr($testimonial->name, 0, 2)) }}</span>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-slate-800">{{ $testimonial->name }}</h4>
                            <p class="text-xs text-slate-500">{{ $testimonial->position }}{{ $testimonial->company ? ', ' . $testimonial->company : '' }}</p>
                        </div>
                    </div>
                </div>
            @empty
                {{-- Fallback static testimonials --}}
                @php
                    $staticTestimonials = [
                        ['name' => 'Ahmad Rizaldi', 'initials' => 'AR', 'role' => 'CEO, PT TechCorp Indonesia', 'color' => 'primary', 'content' => 'Implementasi sistem ERP dari Sienative berhasil meningkatkan efisiensi operasional kami hingga 40%. Tim mereka sangat responsif dan profesional dalam setiap tahap pengerjaan.'],
                        ['name' => 'Siti Purnama', 'initials' => 'SP', 'role' => 'Owner, RetailPro Store', 'color' => 'accent', 'content' => 'Sistem POS dari Sienative sangat user-friendly dan stabil. Integrasi dengan inventory berjalan mulus. Omzet toko kami meningkat 25% setelah menggunakan sistem ini.'],
                        ['name' => 'Budi Wicaksono', 'initials' => 'BW', 'role' => 'Operations Manager, LogisTech', 'color' => 'purple', 'content' => 'Warehouse Management System dari Sienative membantu kami mengelola 3 gudang secara real-time. Kesalahan stok berkurang drastis dan proses pengiriman jadi lebih cepat.'],
                    ];
                @endphp
                @foreach($staticTestimonials as $st)
                    <div class="light-card rounded-3xl p-8 card-hover" data-animate>
                        <div class="flex gap-1 mb-4">
                            @for ($i = 0; $i < 5; $i++)
                                <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <p class="text-slate-600 leading-relaxed mb-6 text-sm italic">"{{ $st['content'] }}"</p>
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-{{ $st['color'] }}-100 flex items-center justify-center">
                                <span class="text-{{ $st['color'] }}-600 font-bold text-sm">{{ $st['initials'] }}</span>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-slate-800">{{ $st['name'] }}</h4>
                                <p class="text-xs text-slate-500">{{ $st['role'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endforelse
        </div>
    </div>
</section>
