@extends('layouts.app')

@section('title', 'Bagikan Pengalaman Anda - Sienative')

@section('content')
<div class="relative min-h-[80vh] bg-slate-50 py-20 lg:py-32 overflow-hidden flex items-center justify-center">
    {{-- Background Decorations --}}
    <div class="absolute inset-x-0 top-0 h-64 bg-gradient-to-b from-primary-900 via-primary-800 to-transparent z-0"></div>
    <div class="absolute top-0 right-0 -mt-20 -mr-20 w-80 h-80 bg-primary-600 rounded-full blur-[100px] opacity-20 pointer-events-none"></div>
    <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-80 h-80 bg-accent-500 rounded-full blur-[120px] opacity-20 pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Card --}}
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100">
            {{-- Card Header --}}
            <div class="bg-gradient-to-r from-primary-800 to-primary-600 p-8 sm:p-12 text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-white/5 opacity-50 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGNpcmNsZSBjeD0iMiIgY3k9IjIiIHI9IjIiIGZpbGw9IiNmZmYiLz48L3N2Zz4=')]"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center mx-auto mb-6 border border-white/20">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-bold text-white mb-4 tracking-tight">Bagikan Pengalaman Anda</h1>
                    <p class="text-primary-100 text-sm sm:text-base max-w-xl mx-auto">
                        Terima kasih telah mempercayakan proyek 
                        @if($invitation->project_title)
                            <strong class="text-white">"{{ $invitation->project_title }}"</strong>
                        @endif
                        kepada Sienative. Masukan Anda sangat berarti bagi kami untuk terus berinovasi.
                    </p>
                </div>
            </div>

            {{-- Card Body --}}
            <div class="p-8 sm:p-12">
                <form action="{{ route('testimonial.submit.store', $invitation->token) }}" method="POST">
                    @csrf

                    <div class="grid sm:grid-cols-2 gap-6 mb-8">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', $invitation->client_name) }}" required
                                   class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition">
                            @error('name') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="company" class="block text-sm font-semibold text-slate-700 mb-2">Nama Perusahaan (Opsional)</label>
                            <input type="text" id="company" name="company" value="{{ old('company', $invitation->company_name) }}"
                                   class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition">
                            @error('company') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="mb-8">
                        <label for="position" class="block text-sm font-semibold text-slate-700 mb-2">Jabatan (Opsional)</label>
                        <input type="text" id="position" name="position" value="{{ old('position') }}"
                               class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition"
                               placeholder="Contoh: CEO, Marketing Manager, dll">
                        @error('position') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-8">
                        <label class="block text-sm font-semibold text-slate-700 mb-4">Seberapa puas Anda dengan hasil kerja Sienative? <span class="text-red-500">*</span></label>
                        
                        {{-- Interactive Star Rating --}}
                        <div class="flex items-center gap-2 group/rating cursor-pointer" id="star-rating-container">
                            <input type="hidden" name="rating" id="rating-input" value="{{ old('rating') }}" required>
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button" data-rating="{{ $i }}" class="star-btn p-1 transition-transform hover:scale-110 focus:outline-none">
                                    <svg class="w-10 h-10 {{ old('rating') && $i <= old('rating') ? 'text-amber-400' : 'text-slate-200' }} transition-colors" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                </button>
                            @endfor
                        </div>
                        <p class="mt-3 text-sm font-semibold text-slate-500" id="rating-text">Pilih penilaian Anda</p>
                        @error('rating') <p class="mt-1.5 text-xs text-red-500">Silakan berikan penilaian bintang.</p> @enderror
                    </div>

                    <div class="mb-10">
                        <label for="content" class="block text-sm font-semibold text-slate-700 mb-2">Testimoni Anda <span class="text-red-500">*</span></label>
                        <textarea id="content" name="content" rows="5" required minlength="20"
                                  class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-2xl text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition resize-y"
                                  placeholder="Ceritakan pengalaman Anda bekerja sama dengan Sienative... Apa perubahan positif yang bisnis Anda rasakan?">{{ old('content') }}</textarea>
                        <p class="mt-2 text-[11px] text-slate-500 text-right">Minimal 20 karakter.</p>
                        @error('content') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="w-full flex items-center justify-center gap-3 px-8 py-4 bg-gradient-to-r from-primary-600 to-primary-500 text-white text-base font-bold rounded-2xl hover:from-primary-500 hover:to-primary-400 hover:-translate-y-1 transition-all duration-300 shadow-xl shadow-primary-600/30">
                        Kirim Testimoni
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                    
                    <p class="mt-6 text-center text-[11px] text-slate-400">
                        Data yang Anda kirimkan aman bersama kami dan hanya akan digunakan untuk keperluan testimoni di website resmi Sienative.
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const stars = document.querySelectorAll('.star-btn');
        const ratingInput = document.getElementById('rating-input');
        const ratingText = document.getElementById('rating-text');
        
        const texts = {
            1: 'Sangat Buruk',
            2: 'Buruk',
            3: 'Cukup',
            4: 'Puas',
            5: 'Sangat Puas'
        };

        function updateStars(rating) {
            stars.forEach(star => {
                const val = parseInt(star.getAttribute('data-rating'));
                const svg = star.querySelector('svg');
                
                if (!isNaN(rating) && val <= rating) {
                    svg.classList.add('text-amber-400');
                    svg.classList.remove('text-slate-200');
                } else {
                    svg.classList.add('text-slate-200');
                    svg.classList.remove('text-amber-400');
                }
            });
            ratingText.textContent = (!isNaN(rating) && rating > 0 && texts[rating]) ? texts[rating] : 'Pilih penilaian Anda';
        }


        stars.forEach(star => {
            // Hover effect
            star.addEventListener('mouseenter', function() {
                updateStars(parseInt(this.getAttribute('data-rating')));
            });

            // Click to set
            star.addEventListener('click', function() {
                const rating = parseInt(this.getAttribute('data-rating'));
                ratingInput.value = rating;
                updateStars(rating);
            });
        });

        // Reset hover state when leaving container
        const container = document.getElementById('star-rating-container');
        if (container) {
            container.addEventListener('mouseleave', function() {
                updateStars(parseInt(ratingInput.value));
            });
        }
    });
</script>
@endpush
@endsection
