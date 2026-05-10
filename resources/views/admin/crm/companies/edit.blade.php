@extends('admin.layouts.app')

@section('title', 'Edit Perusahaan')
@section('page-title', 'Edit Data Perusahaan')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.crm.companies.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 transition flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm max-w-3xl">
        <form action="{{ route('admin.crm.companies.update', $company) }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Nama Perusahaan <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $company->name) }}" required 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">
                    @error('name')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Industri / Bidang</label>
                    <input type="text" name="industry" value="{{ old('industry', $company->industry) }}" placeholder="Misal: Teknologi, Retail, dll"
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">
                    @error('industry')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Email Perusahaan</label>
                    <input type="email" name="email" value="{{ old('email', $company->email) }}" 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">
                    @error('email')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="space-y-1">
                    <label class="block text-sm font-medium text-slate-700">Telepon Office</label>
                    <input type="text" name="phone" value="{{ old('phone', $company->phone) }}" 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">
                    @error('phone')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="space-y-1 md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Website URL</label>
                    <input type="url" name="website" value="{{ old('website', $company->website) }}" placeholder="https://..."
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">
                    @error('website')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>

                <div class="space-y-1 md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700">Alamat Lengkap</label>
                    <textarea name="address" rows="3" 
                        class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:bg-white focus:ring-1 focus:ring-primary-500 transition">{{ old('address', $company->address) }}</textarea>
                    @error('address')<span class="text-xs text-red-500">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                <a href="{{ route('admin.crm.companies.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-primary-600 hover:bg-primary-500 rounded-xl transition shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
