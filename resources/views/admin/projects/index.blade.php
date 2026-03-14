@extends('admin.layouts.app')

@section('title', 'Proyek')
@section('page-title', 'Proyek')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <p class="text-sm text-slate-500">Kelola portofolio proyek perusahaan.</p>
        <a href="{{ route('admin.projects.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Proyek
        </a>
    </div>

    <div class="mb-6">
        <form method="GET" action="{{ route('admin.projects.index') }}" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari proyek..."
                class="flex-1 px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition">
            <button type="submit" class="px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition">Cari</button>
        </form>
    </div>

    @if($projects->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm px-6 py-16 text-center">
            <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
            <p class="text-sm text-slate-500 font-medium">Belum ada proyek.</p>
            <p class="text-xs text-slate-400 mt-1">Tambahkan portofolio proyek perusahaan Anda.</p>
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($projects as $project)
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden group">
                    <div class="aspect-video bg-slate-100 relative overflow-hidden">
                        @if($project->image_path)
                            <img src="{{ asset($project->image_path) }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-12 h-12 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                        @endif
                        @if($project->category)
                            <span class="absolute top-3 left-3 px-2.5 py-1 text-[10px] font-bold bg-white/90 backdrop-blur-sm text-slate-700 rounded-lg">{{ $project->category }}</span>
                        @endif
                    </div>
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-2 mb-1">
                            <h3 class="text-sm font-semibold text-slate-800">{{ $project->title }}</h3>
                            <form method="POST" action="{{ route('admin.projects.toggle', $project) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="px-2 py-0.5 text-[9px] font-bold rounded-full shrink-0 {{ $project->is_active ? 'bg-accent-50 text-accent-700 border border-accent-200' : 'bg-slate-50 text-slate-400 border border-slate-200' }}">
                                    {{ $project->is_active ? 'Aktif' : 'Off' }}
                                </button>
                            </form>
                        </div>
                        @if($project->client_name)
                            <p class="text-xs text-slate-400 mb-2">{{ $project->client_name }}</p>
                        @endif
                        <p class="text-xs text-slate-500 line-clamp-2 mb-3">{{ Str::limit($project->description, 100) }}</p>
                        <div class="flex items-center gap-1 pt-3 border-t border-slate-50">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="flex-1 py-1.5 text-xs font-medium text-center text-slate-500 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition">Edit</a>
                            <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" class="flex-1" onsubmit="return confirm('Yakin ingin menghapus proyek ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full py-1.5 text-xs font-medium text-slate-500 hover:text-red-500 hover:bg-red-50 rounded-lg transition">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($projects->hasPages())
            <div class="mt-6">{{ $projects->links() }}</div>
        @endif
    @endif
@endsection
