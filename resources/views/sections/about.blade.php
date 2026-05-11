{{-- About Section --}}
<section id="about" class="relative py-24 lg:py-32 overflow-hidden bg-white">
    <div class="absolute top-0 right-0 w-96 h-96 bg-primary-100/40 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            {{-- Left: Visual --}}
            <div class="relative" data-animate>
                <div class="relative z-10 light-card rounded-3xl p-8">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-primary-50 rounded-2xl p-6 text-center border border-primary-100">
                            <div class="w-12 h-12 rounded-xl bg-primary-100 flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="text-2xl font-bold text-slate-800" data-counter="50" data-suffix="+">0</div>
                            <div class="text-xs text-slate-500 mt-1">Proyek Selesai</div>
                        </div>
                        <div class="bg-accent-50 rounded-2xl p-6 text-center border border-accent-100">
                            <div class="w-12 h-12 rounded-xl bg-accent-100 flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div class="text-2xl font-bold text-slate-800" data-counter="30" data-suffix="+">0</div>
                            <div class="text-xs text-slate-500 mt-1">Klien Aktif</div>
                        </div>
                        <div class="bg-purple-50 rounded-2xl p-6 text-center border border-purple-100">
                            <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div class="text-2xl font-bold text-slate-800" data-counter="5" data-suffix="+">0</div>
                            <div class="text-xs text-slate-500 mt-1">Tahun Pengalaman</div>
                        </div>
                        <div class="bg-amber-50 rounded-2xl p-6 text-center border border-amber-100">
                            <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                            </div>
                            <div class="text-2xl font-bold text-slate-800" data-counter="99" data-suffix="%">0</div>
                            <div class="text-xs text-slate-500 mt-1">Kepuasan Klien</div>
                        </div>
                    </div>
                </div>
                <div class="absolute -z-10 -bottom-4 -right-4 w-full h-full rounded-3xl bg-gradient-to-r from-primary-100 to-accent-100"></div>
            </div>

            {{-- Right: Text --}}
            <div data-animate>
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-50 text-xs font-medium text-primary-600 mb-6 border border-primary-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Tentang Kami
                </div>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mb-6 leading-tight">
                    Partner Terpercaya untuk <span class="gradient-text-blue">Solusi Digital</span> Anda
                </h2>
                <div class="section-line mb-6"></div>
                <p class="text-slate-600 leading-relaxed mb-6">
                    <strong class="text-slate-800">Sienative Digital Indonesia</strong> adalah perusahaan IT Consultant yang berfokus pada penyediaan solusi teknologi informasi yang inovatif dan terpercaya. Kami membantu bisnis dari berbagai skala untuk bertransformasi secara digital melalui konsultasi strategis dan produk SaaS yang handal.
                </p>
                <p class="text-slate-500 leading-relaxed mb-8">
                    Dengan tim yang berpengalaman dan berdedikasi, kami tidak hanya menyediakan layanan IT consulting, tetapi juga mengembangkan produk SaaS ERP seperti Warehouse Management System, Point of Sale (POS), Inventory, dan banyak lagi — dirancang khusus untuk kebutuhan bisnis Indonesia.
                </p>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-accent-100 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-slate-600 text-sm">Konsultasi IT strategis yang disesuaikan dengan kebutuhan bisnis Anda</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-accent-100 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-slate-600 text-sm">Produk SaaS ERP dengan teknologi terkini dan harga terjangkau</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-accent-100 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <span class="text-slate-600 text-sm">Support teknis 24/7 dan pendampingan implementasi penuh</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
