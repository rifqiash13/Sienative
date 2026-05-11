@extends('admin.layouts.app')

@section('title', 'Layanan')
@section('page-title', 'Layanan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <p class="text-sm text-slate-500">Kelola layanan yang ditampilkan di website.</p>
        <a href="{{ route('admin.services.create') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-2 px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Layanan
        </a>
    </div>

    <div class="mb-6">
        <form method="GET" action="{{ route('admin.services.index') }}" class="flex flex-col sm:flex-row gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari layanan..."
                class="flex-1 w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition">
            <button type="submit" class="w-full sm:w-auto px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition">Cari</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        @if($services->isEmpty())
            <div class="px-6 py-16 text-center">
                <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                <p class="text-sm text-slate-500 font-medium">Belum ada layanan.</p>
                <p class="text-xs text-slate-400 mt-1">Tambahkan layanan yang ditawarkan perusahaan Anda.</p>
            </div>
        @else
            <div class="w-full overflow-hidden">
                <table class="w-full text-left whitespace-normal break-words">
                    <thead>
                        <tr class="border-b border-slate-100">
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Layanan</th>
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider hidden md:table-cell">Deskripsi</th>
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Warna</th>
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($services as $service)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-3 sm:px-6 py-4">
                                    <p class="text-sm font-semibold text-slate-800">{{ $service->title }}</p>
                                    <p class="text-xs text-slate-400">#{{ $service->sort_order }}</p>
                                </td>
                                <td class="px-3 sm:px-6 py-4 hidden md:table-cell">
                                    <p class="text-sm text-slate-500 truncate max-w-xs">{{ Str::limit($service->description, 80) }}</p>
                                </td>
                                <td class="px-3 sm:px-6 py-4">
                                    <span class="px-2 py-1 text-[10px] font-medium text-{{ $service->color }}-700 bg-{{ $service->color }}-50 border border-{{ $service->color }}-100 rounded-lg">{{ $service->color }}</span>
                                </td>
                                <td class="px-3 sm:px-6 py-4">
                                    <form method="POST" action="{{ route('admin.services.toggle', $service) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 text-[10px] font-bold rounded-full transition {{ $service->is_active ? 'bg-accent-50 text-accent-700 border border-accent-200 hover:bg-accent-100' : 'bg-slate-50 text-slate-400 border border-slate-200 hover:bg-slate-100' }}">
                                            {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-3 sm:px-6 py-4">
                                    <div class="flex items-center gap-1">
                                        <a href="{{ route('admin.services.edit', $service) }}" class="p-1.5 text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($services->hasPages())
                <div class="px-3 sm:px-6 py-4 border-t border-slate-100">{{ $services->links() }}</div>
            @endif
        @endif
    </div>
@endsection
