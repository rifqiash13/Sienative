@extends('admin.layouts.app')

@section('title', 'Edit FAQ')
@section('page-title', 'Edit FAQ')

@section('content')
<div class="">
    <div class="mb-6">
        <a href="{{ route('admin.faqs.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-primary-600 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar
        </a>
    </div>

    <form action="{{ route('admin.faqs.update', $faq) }}" method="POST" class="bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden p-6 sm:p-8 space-y-6">
        @csrf @method('PUT')
        
        <div class="space-y-4">
            <div>
                <label for="question" class="block text-sm font-medium text-slate-700 mb-1.5">Pertanyaan <span class="text-red-500">*</span></label>
                <input type="text" id="question" name="question" value="{{ old('question', $faq->question) }}" required
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition"
                       placeholder="Contoh: Apa itu Sienative?">
                @error('question') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="answer" class="block text-sm font-medium text-slate-700 mb-1.5">Jawaban <span class="text-red-500">*</span></label>
                <textarea id="answer" name="answer" rows="4" required
                          class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition resize-none"
                          placeholder="Masukkan jawaban yang ringkas dan jelas...">{{ old('answer', $faq->answer) }}</textarea>
                @error('answer') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label for="sort_order" class="block text-sm font-medium text-slate-700 mb-1.5">Urutan Tampil</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $faq->sort_order) }}"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition">
                    <p class="mt-1.5 text-xs text-slate-500">Angka kecil tampil lebih dulu (0, 1, 2, ...)</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-3">Status Visibilitas</label>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $faq->is_active) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-primary-600 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600"></div>
                        <span class="ml-3 text-sm font-medium text-slate-700">Aktifkan FAQ Ini</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
            <a href="{{ route('admin.faqs.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-xl transition">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition shadow-sm">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
