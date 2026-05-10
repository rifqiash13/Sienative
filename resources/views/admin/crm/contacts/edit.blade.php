@extends('admin.layouts.app')

@section('title', 'Edit Kontak')
@section('page-title', 'Edit Data Kontak')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.crm.contacts.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 transition flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm max-w-3xl">
        <form action="{{ route('admin.crm.contacts.update', $contact) }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Nama Depan <span class="text-red-500">*</span></label>
                    <input type="text" name="first_name" value="{{ old('first_name', $contact->first_name) }}" required 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">
                    @error('first_name')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Nama Belakang</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $contact->last_name) }}" 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">
                    @error('last_name')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Email Utama</label>
                    <input type="email" name="email" value="{{ old('email', $contact->email) }}" 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">
                    @error('email')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Nomor HP/WA</label>
                    <input type="text" name="phone" value="{{ old('phone', $contact->phone) }}" 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">
                    @error('phone')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Perusahaan <span class="text-xs text-slate-400">(Opsional)</span></label>
                    <select name="crm_company_id" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">
                        <option value="">-- Pilih Perusahaan --</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ old('crm_company_id', $contact->crm_company_id) == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                        @endforeach
                    </select>
                    @error('crm_company_id')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Jabatan / Posisi</label>
                    <input type="text" name="job_title" value="{{ old('job_title', $contact->job_title) }}" placeholder="Misal: Manager, CEO, dll"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">
                    @error('job_title')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <a href="{{ route('admin.crm.contacts.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-primary-600 hover:bg-primary-500 rounded-xl transition shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
