{{-- Contact Section --}}
@php
    $contactEmail = \App\Models\Setting::get('contact_email', 'hello@sienative.co.id');
    $contactPhone = \App\Models\Setting::get('contact_phone', '+62 812 3456 7890');
    $contactAddress = \App\Models\Setting::get('contact_address', 'Tangerang, Indonesia');
    $operatingHours = \App\Models\Setting::get('operating_hours', 'Senin - Jumat: 09:00 - 18:00 WIB');
@endphp

<section id="contact" class="relative py-24 lg:py-32 overflow-hidden bg-white">
    <div class="absolute top-0 left-0 w-96 h-96 bg-primary-100/30 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-16" data-animate>
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary-50 text-xs font-medium text-primary-600 mb-6 border border-primary-100">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Hubungi Kami
            </div>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 mb-4">Mari <span class="gradient-text-blue">Berdiskusi</span></h2>
            <div class="section-line mx-auto mb-6"></div>
            <p class="text-slate-500">Hubungi kami untuk konsultasi gratis dan temukan solusi terbaik untuk bisnis Anda.</p>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="max-w-3xl mx-auto mb-8">
                <div class="bg-accent-50 border border-accent-200 text-accent-700 px-6 py-4 rounded-2xl text-sm flex items-center gap-3">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <div class="grid lg:grid-cols-5 gap-10">
            {{-- Contact Info --}}
            <div class="lg:col-span-2 space-y-6" data-animate>
                <div class="light-card rounded-2xl p-6 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-primary-50 border border-primary-100 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-slate-800 mb-1">Alamat</h4>
                        <p class="text-sm text-slate-500">{{ $contactAddress }}</p>
                    </div>
                </div>

                <div class="light-card rounded-2xl p-6 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-accent-50 border border-accent-100 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-slate-800 mb-1">Email</h4>
                        <p class="text-sm text-slate-500">{{ $contactEmail }}</p>
                    </div>
                </div>

                <div class="light-card rounded-2xl p-6 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-purple-50 border border-purple-100 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-slate-800 mb-1">Telepon</h4>
                        <p class="text-sm text-slate-500">{{ $contactPhone }}</p>
                    </div>
                </div>

                <div class="light-card rounded-2xl p-6 flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-slate-800 mb-1">Jam Operasional</h4>
                        <p class="text-sm text-slate-500">{{ $operatingHours }}</p>
                    </div>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="lg:col-span-3" data-animate>
                <div class="light-card rounded-3xl p-8">
                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                        @csrf
                        <div class="grid sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap</label>
                                <input type="text" name="name" value="{{ old('name') }}" required placeholder="John Doe" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition text-sm">
                                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" required placeholder="john@example.com" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition text-sm">
                                @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Perusahaan</label>
                            <input type="text" name="company" value="{{ old('company') }}" placeholder="Nama perusahaan Anda" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Layanan yang Diinginkan</label>
                            <select name="service" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition text-sm">
                                <option value="">Pilih layanan</option>
                                <option value="consulting" {{ old('service') === 'consulting' ? 'selected' : '' }}>IT Consulting</option>
                                <option value="erp" {{ old('service') === 'erp' ? 'selected' : '' }}>ERP System</option>
                                <option value="pos" {{ old('service') === 'pos' ? 'selected' : '' }}>Point of Sale (POS)</option>
                                <option value="warehouse" {{ old('service') === 'warehouse' ? 'selected' : '' }}>Warehouse Management</option>
                                <option value="custom" {{ old('service') === 'custom' ? 'selected' : '' }}>Custom Development</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">Pesan</label>
                            <textarea name="message" rows="4" required placeholder="Ceritakan kebutuhan Anda..." class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition text-sm resize-none">{{ old('message') }}</textarea>
                            @error('message') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="w-full py-4 bg-gradient-to-r from-primary-600 to-primary-500 text-white font-bold rounded-2xl shadow-lg shadow-primary-600/20 hover:shadow-primary-500/40 hover:scale-[1.02] transition-all duration-300">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
