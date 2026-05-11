@extends('admin.layouts.app')

@section('title', 'Manajemen Proyek')
@section('page-title', 'Manajemen Proyek')

@section('content')

@if(session('success'))
    <div class="mb-6 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold rounded-xl px-5 py-3.5">
        <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        {{ session('success') }}
    </div>
@endif

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
        <div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-800">Manajemen Proyek</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelola timeline, tim, dan target finansial semua proyek aktif Anda.</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-2 px-5 py-2.5 bg-primary-600 text-white text-sm font-bold rounded-xl hover:bg-primary-700 transition shadow-md shadow-primary-200 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Proyek Baru
        </a>
    </div>

    <!-- Stats -->
    @php
        $totalProjects = $projects->total();
        $activeProjects = $projects->getCollection()->where('is_active', true)->count();
        $totalRevenue = $projects->getCollection()->sum('revenue');
    @endphp
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 sm:p-5">
            <p class="text-[10px] sm:text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Total Proyek</p>
            <p class="text-2xl sm:text-3xl font-black text-slate-800">{{ $projects->total() }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 sm:p-5">
            <p class="text-[10px] sm:text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Aktif (Halaman Ini)</p>
            <p class="text-2xl sm:text-3xl font-black text-emerald-600">{{ $projects->getCollection()->where('is_active', true)->count() }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 sm:p-5 sm:col-span-2">
            <p class="text-[10px] sm:text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Total Revenue Pipeline</p>
            <p class="text-2xl sm:text-3xl font-black text-primary-600">Rp {{ number_format($projects->getCollection()->sum('revenue'), 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <!-- Toolbar -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-slate-50/50">
            <form method="GET" action="{{ route('admin.projects.index') }}" class="flex-1 w-full sm:max-w-md relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama proyek, klien, atau kategori..."
                    class="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition shadow-sm">
            </form>
        </div>

        @if($projects->isEmpty())
            <div class="px-6 py-20 text-center flex flex-col items-center justify-center">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <p class="text-base font-bold text-slate-700 mb-1">Belum Ada Proyek</p>
                <p class="text-sm text-slate-500 max-w-sm">Mulai buat proyek pertama Anda untuk mengelola tim dan timeline.</p>
            </div>
        @else
            <div class="w-full overflow-hidden">
                <table class="w-full text-left border-collapse whitespace-normal break-words">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100 uppercase text-[10px] font-bold text-slate-400 tracking-wider">
                            <th class="px-3 sm:px-5 py-4 w-10">Status</th>
                            <th class="px-3 sm:px-5 py-4">Proyek</th>
                            <th class="px-3 sm:px-5 py-4 hidden md:table-cell">Kategori</th>
                            <th class="px-3 sm:px-5 py-4 text-right">Revenue</th>
                            <th class="px-3 sm:px-5 py-4 hidden sm:table-cell">Deadline</th>
                            <th class="px-3 sm:px-5 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($projects as $project)
                            @php
                                $isOverdue = $project->deadline_date && $project->deadline_date->isPast();
                                $isNearing = $project->deadline_date && $project->deadline_date->isFuture() && $project->deadline_date->diffInDays(now()) <= 7;
                                $milestonesCount = $project->milestones_count ?? 0;
                                $doneMilestones = $project->done_milestones_count ?? 0;
                            @endphp
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-3 sm:px-5 py-4 align-middle">
                                    <form method="POST" action="{{ route('admin.projects.toggle', $project) }}" class="inline-block" title="{{ $project->is_active ? 'Arsipkan' : 'Aktifkan' }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="w-8 h-8 rounded-lg flex items-center justify-center transition-colors {{ $project->is_active ? 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100' : 'bg-slate-100 text-slate-400 hover:bg-slate-200' }}">
                                            @if($project->is_active)
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            @else
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                                            @endif
                                        </button>
                                    </form>
                                </td>
                                <td class="px-3 sm:px-5 py-4 align-middle">
                                    <div class="flex flex-col gap-1">
                                        <a href="{{ route('admin.projects.show', $project) }}" class="text-sm font-bold text-slate-800 hover:text-primary-600 transition truncate max-w-[200px] sm:max-w-xs">{{ $project->title }}</a>
                                        @if($project->client_name)
                                            <div class="flex items-center gap-1.5 text-xs text-slate-500">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                                {{ $project->client_name }}
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-3 sm:px-5 py-4 align-middle hidden md:table-cell">
                                    @if($project->category)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[11px] font-semibold bg-primary-50 text-primary-700 border border-primary-100">{{ $project->category }}</span>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-3 sm:px-5 py-4 align-middle text-right">
                                    @if($project->revenue > 0)
                                        <div class="text-sm font-extrabold text-slate-700">Rp {{ number_format($project->revenue, 0, ',', '.') }}</div>
                                    @else
                                        <span class="text-xs font-semibold text-slate-400 bg-slate-100 px-2 py-1 rounded">TBD</span>
                                    @endif
                                </td>
                                <td class="px-3 sm:px-5 py-4 align-middle hidden sm:table-cell">
                                    @if($project->deadline_date)
                                        <div class="flex flex-col gap-1">
                                            <span class="text-xs font-semibold {{ $isOverdue ? 'text-red-600' : ($isNearing ? 'text-orange-600' : 'text-slate-600') }}">{{ $project->deadline_date->format('d M Y') }}</span>
                                            <span class="text-[10px] font-bold {{ $isOverdue ? 'text-red-500 bg-red-50 px-1.5 py-0.5 rounded inline-block w-max' : 'text-slate-400' }}">{{ $isOverdue ? '⚠ Lewat Target' : $project->deadline_date->diffForHumans() }}</span>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">Belum Diatur</span>
                                    @endif
                                </td>
                                <td class="px-3 sm:px-5 py-4 align-middle text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.projects.show', $project) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary-50 text-primary-700 text-xs font-bold rounded-lg hover:bg-primary-100 transition shadow-sm whitespace-nowrap">
                                            Buka <span class="hidden sm:inline">Workspace</span>
                                        </a>
                                        <a href="{{ route('admin.projects.edit', $project) }}" class="w-8 h-8 flex items-center justify-center text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" onsubmit="return confirm('Yakin hapus proyek ini?')" class="inline-block">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="w-8 h-8 flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus">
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

            @if($projects->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $projects->links('pagination::tailwind') }}
                </div>
            @endif
        @endif
    </div>
</div>

@endsection
