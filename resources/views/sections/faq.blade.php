{{-- FAQ Section --}}
<section id="faq" class="relative py-24 lg:py-32 overflow-hidden bg-slate-50">
    <div class="relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16" data-animate>
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-50 text-xs font-medium text-primary-600 mb-6 border border-primary-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                FAQ
            </div>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-4">Pertanyaan yang <span class="gradient-text-blue">Sering Ditanyakan</span></h2>
            <div class="section-line mx-auto mb-6"></div>
            <p class="text-slate-500">Temukan jawaban untuk pertanyaan umum seputar layanan dan produk kami.</p>
        </div>

        <div class="space-y-4" data-animate>
            @php
                $faqs = \App\Models\Faq::active()->orderBy('sort_order')->get();
            @endphp

            @if($faqs->isEmpty())
                <div class="text-center py-8">
                    <p class="text-slate-500 font-medium">Belum ada FAQ untuk ditampilkan.</p>
                </div>
            @else
                @foreach ($faqs as $index => $faq)
                    <details class="group light-card rounded-2xl overflow-hidden" {{ $index === 0 ? 'open' : '' }}>
                        <summary class="flex items-center justify-between cursor-pointer px-6 py-5 text-left">
                            <span class="text-sm font-semibold text-slate-800 pr-4">{{ $faq->question }}</span>
                            <svg class="w-5 h-5 text-primary-500 shrink-0 transition-transform duration-300 group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </summary>
                        <div class="px-6 pb-5 -mt-1">
                            <p class="text-sm text-slate-500 leading-relaxed">{{ $faq->answer }}</p>
                        </div>
                    </details>
                @endforeach
            @endif
        </div>
    </div>
</section>
