@extends('admin.layouts.app')

@section('title', 'Buat Tautan Testimoni')
@section('page-title', 'Kelola Testimoni')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('admin.testimonials.index') }}" class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition" title="Kembali">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    </a>
    <p class="text-sm text-slate-500">Buat tautan unik untuk dikirimkan ke klien khusus Anda.</p>
</div>

<div>
    <div class="bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden relative">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-primary-600 to-primary-400"></div>
        <div class="p-6 sm:p-8">
            <div class="flex items-center gap-4 mb-6 pb-6 border-b border-slate-100">
                <div class="w-12 h-12 rounded-xl bg-primary-50 text-primary-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Generator Link Testimoni</h2>
                    <p class="text-xs text-slate-500 mt-1">Isi detail di bawah untuk mendapatkan link yang bisa diakses klien.</p>
                </div>
            </div>

            <form action="{{ route('admin.testimonials.generate.store') }}" method="POST">
                @csrf

                <div class="space-y-6">
                    <div>
                        <label for="project_id" class="block text-sm font-medium text-slate-700 mb-1.5">Pilih Proyek (Opsional)</label>
                        <select id="project_id" name="project_id" 
                                class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition">
                            <option value="">Pilih Proyek jika relevan...</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>
                                    {{ $project->title }} ({{ $project->client_name }})
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1.5 text-[10px] text-slate-500">Jika dipilih, nama klien dan perusahaan akan diisi otomatis di form.</p>
                        @error('project_id') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <label for="client_name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Klien / Penanggung Jawab <span class="text-red-500">*</span></label>
                            <input type="text" id="client_name" name="client_name" value="{{ old('client_name') }}" required
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition"
                                   placeholder="Contoh: Budi Santoso">
                            @error('client_name') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="company_name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Perusahaan (Opsional)</label>
                            <input type="text" id="company_name" name="company_name" value="{{ old('company_name') }}"
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition"
                                   placeholder="Contoh: PT. Inovasi Maju">
                            @error('company_name') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <label for="client_email" class="block text-sm font-medium text-slate-700 mb-1.5">Email Klien (Opsional)</label>
                            <input type="email" id="client_email" name="client_email" value="{{ old('client_email') }}"
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition"
                                   placeholder="budi@example.com">
                            <p class="mt-1.5 text-[10px] text-slate-500">Hanya untuk pencatatan internal.</p>
                            @error('client_email') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="expires_in_days" class="block text-sm font-medium text-slate-700 mb-1.5">Masa Berlaku Link (Hari)</label>
                            <input type="number" id="expires_in_days" name="expires_in_days" value="{{ old('expires_in_days', 7) }}" min="1" max="90"
                                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition"
                                   placeholder="7">
                            <p class="mt-1.5 text-[10px] text-slate-500">Kosongkan jika tautan aktif selamanya.</p>
                            @error('expires_in_days') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.testimonials.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-xl transition">Batal</a>
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        Generate Tautan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const projectSelect = document.getElementById('project_id');
        const companyInput = document.getElementById('company_name');
        
        if (projectSelect && companyInput) {
            projectSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.value !== '') {
                    // Extract client name from text like "Project Title (Client Name)"
                    const text = selectedOption.text;
                    const match = text.match(/\(([^)]+)\)$/);
                    if (match && match[1]) {
                        companyInput.value = match[1];
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection
