@extends('admin.layouts.app')

@section('title', 'CRM - Perusahaan')
@section('page-title', 'Data Perusahaan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <p class="text-sm text-slate-500">Kelola data perusahaan klien atau prospek Anda.</p>
        <a href="{{ route('admin.crm.companies.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Perusahaan
        </a>
    </div>

    @if($companies->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm px-6 py-16 text-center">
            <p class="text-sm text-slate-500 font-medium">Belum ada data perusahaan.</p>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="w-full overflow-hidden">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-slate-500 font-medium border-b border-slate-100">
                        <tr>
                            <th class="px-3 sm:px-6 py-4">Nama Perusahaan</th>
                            <th class="px-3 sm:px-6 py-4">Industri</th>
                            <th class="px-3 sm:px-6 py-4">Email & Telepon</th>
                            <th class="px-3 sm:px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($companies as $company)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-3 sm:px-6 py-4">
                                <span class="font-medium text-slate-800">{{ $company->name }}</span>
                                @if($company->website)
                                    <div class="text-xs text-slate-400 mt-0.5">{{ $company->website }}</div>
                                @endif
                            </td>
                            <td class="px-3 sm:px-6 py-4 text-slate-600">{{ $company->industry ?? '-' }}</td>
                            <td class="px-3 sm:px-6 py-4">
                                <div class="text-slate-800">{{ $company->email ?? '-' }}</div>
                                <div class="text-xs text-slate-500 mt-0.5">{{ $company->phone ?? '-' }}</div>
                            </td>
                            <td class="px-3 sm:px-6 py-4 text-right space-x-2 w-32">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.crm.companies.edit', $company) }}" class="text-primary-600 hover:text-primary-800 p-2 bg-primary-50 hover:bg-primary-100 rounded-lg transition">Edit</a>
                                    <form action="{{ route('admin.crm.companies.destroy', $company) }}" method="POST" onsubmit="return confirm('Hapus perusahaan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 p-2 bg-red-50 hover:bg-red-100 rounded-lg transition">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-4">{{ $companies->links() }}</div>
    @endif
@endsection
