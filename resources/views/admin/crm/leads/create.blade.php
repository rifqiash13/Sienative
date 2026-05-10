@extends('admin.layouts.app')

@section('title', 'Tambah Peluang (Lead)')
@section('page-title', 'Tambah Peluang Penjualan')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.crm.leads.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 transition flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm max-w-3xl">
        <form action="{{ route('admin.crm.leads.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-1 md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Judul Peluang <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Misal: Proyek Sistem ERP PT ABC"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">
                    @error('title')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Kontak Person <span class="text-xs text-slate-400">(Opsional)</span></label>
                    <select name="crm_contact_id" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">
                        <option value="">-- Pilih Kontak --</option>
                        @foreach($contacts as $contact)
                            <option value="{{ $contact->id }}" {{ old('crm_contact_id') == $contact->id ? 'selected' : '' }}>
                                {{ $contact->first_name }} {{ $contact->last_name }} 
                                {{ $contact->company ? '('.$contact->company->name.')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('crm_contact_id')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Estimasi Nilai (Rp)</label>
                    <input type="text" name="value" value="{{ old('value') }}"
                        class="rupiah-input w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">
                    @error('value')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>



                <div class="space-y-1 md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Estimasi Tanggal Tutup (Close Date)</label>
                    <input type="date" name="expected_close_date" value="{{ old('expected_close_date') }}" 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">
                    @error('expected_close_date')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="space-y-1 md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Deskripsi / Catatan Tambahan</label>
                    <textarea name="description" rows="4" 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">{{ old('description') }}</textarea>
                    @error('description')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <a href="{{ route('admin.crm.leads.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-primary-600 hover:bg-primary-500 rounded-xl transition shadow-sm">Simpan Peluang</button>
            </div>
        </form>
    </div>
@endsection
