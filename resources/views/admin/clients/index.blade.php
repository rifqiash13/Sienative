@extends('admin.layouts.app')

@section('title', 'Klien & Partner')
@section('page-title', 'Klien & Partner')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <p class="text-sm text-slate-500">Kelola logo klien dan partner yang ditampilkan di website.</p>
        <a href="{{ route('admin.clients.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Klien
        </a>
    </div>

    <div class="mb-6">
        <form method="GET" action="{{ route('admin.clients.index') }}" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama klien..."
                class="flex-1 px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition">
            <button type="submit" class="px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition">Cari</button>
        </form>
    </div>

    @if($clients->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm px-6 py-16 text-center">
            <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <p class="text-sm text-slate-500 font-medium">Belum ada klien.</p>
            <p class="text-xs text-slate-400 mt-1">Tambahkan logo klien dan partner perusahaan Anda.</p>
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach($clients as $client)
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden group">
                    <div class="aspect-[3/2] bg-slate-50 flex items-center justify-center p-6 border-b border-slate-100">
                        @if($client->logo_path)
                            <img src="{{ \Illuminate\Support\Str::startsWith($client->logo_path, 'uploads/') ? asset($client->logo_path) : asset('storage/' . $client->logo_path) }}" alt="{{ $client->name }}" class="max-h-16 max-w-full object-contain">
                        @else
                            <div class="w-16 h-16 bg-slate-100 rounded-xl flex items-center justify-center">
                                <span class="text-xl font-bold text-slate-300">{{ strtoupper(substr($client->name, 0, 2)) }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="text-sm font-semibold text-slate-800 truncate">{{ $client->name }}</h3>
                            <form method="POST" action="{{ route('admin.clients.toggle', $client) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-2 py-0.5 text-[9px] font-bold rounded-full transition {{ $client->is_active ? 'bg-accent-50 text-accent-700 border border-accent-200' : 'bg-slate-50 text-slate-400 border border-slate-200' }}">
                                    {{ $client->is_active ? 'Aktif' : 'Off' }}
                                </button>
                            </form>
                        </div>
                        @if($client->website_url)
                            <p class="text-xs text-slate-400 truncate mb-3">{{ $client->website_url }}</p>
                        @endif
                        <div class="flex items-center gap-1 pt-3 border-t border-slate-50">
                            <a href="{{ route('admin.clients.edit', $client) }}" class="flex-1 py-1.5 text-xs font-medium text-center text-slate-500 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition">Edit</a>
                            <form method="POST" action="{{ route('admin.clients.destroy', $client) }}" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus klien ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full py-1.5 text-xs font-medium text-slate-500 hover:text-red-500 hover:bg-red-50 rounded-lg transition">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($clients->hasPages())
            <div class="mt-6">{{ $clients->links() }}</div>
        @endif
    @endif
@endsection
