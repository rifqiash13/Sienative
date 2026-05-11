@extends('admin.layouts.app')

@section('title', 'Dashboard Manajerial')
@section('page-title', 'Selamat datang kembali!')

@section('content')
<div class="space-y-6">

    <!-- Greeting & Quick Actions -->
    <div class="flex flex-col sm:flex-row justify-between items-start gap-4 p-6 bg-white border border-slate-100 rounded-3xl shadow-sm relative overflow-hidden">
        <div class="absolute -right-10 -top-10 w-48 h-48 bg-gradient-to-br from-indigo-50 to-blue-50 rounded-full opacity-50 pointer-events-none"></div>
        <div class="relative z-10">
            <h1 class="text-xl sm:text-2xl font-black text-slate-800 mb-1">Overview Bisnis Anda</h1>
            <p class="text-xs sm:text-sm text-slate-500 font-medium tracking-wide">Pantau metrik utama, proyek, dan performa tim talent Anda hari ini.</p>
        </div>
        <div class="flex flex-col sm:flex-row w-full sm:w-auto gap-2 relative z-10">
            <a href="{{ route('admin.projects.create') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Proyek Baru
            </a>
            <a href="{{ route('admin.freelancer-candidates.index') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-1.5 px-4 py-2 bg-slate-100 text-slate-700 text-sm font-bold rounded-xl hover:bg-slate-200 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Kandidat Baru
            </a>
        </div>
    </div>

    <!-- Main Stats Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <!-- Revenue Stat -->
        <div class="bg-gradient-to-br from-emerald-500 to-green-600 rounded-3xl p-6 text-white shadow-md relative overflow-hidden group">
            <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-white/10 rounded-full blur-2xl group-hover:bg-white/20 transition-all"></div>
            <div class="relative z-10">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center mb-4 backdrop-blur-sm">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="text-xs font-bold text-emerald-100 uppercase tracking-widest mb-1">Total Nilai Proyek</p>
                <p class="text-2xl sm:text-3xl font-black">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
                <div class="mt-4 flex items-center gap-2 text-[10px] font-semibold bg-black/10 w-fit px-2.5 py-1 rounded-full">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    Gross Revenue
                </div>
            </div>
        </div>

        <!-- Clients Stat -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm relative overflow-hidden group hover:border-blue-200 transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-all text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
            <p class="text-xl sm:text-2xl font-black text-slate-800">{{ $stats['total_clients'] }}</p>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Klien Bisnis</p>
            <div class="w-full h-1 bg-slate-100 rounded-full mt-4"><div class="h-full bg-blue-500 rounded-full" style="width: 70%"></div></div>
        </div>

        <!-- Projects Stat -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm relative overflow-hidden group hover:border-indigo-200 transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-all text-indigo-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
            <p class="text-xl sm:text-2xl font-black text-slate-800">{{ $stats['total_projects'] }}</p>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Proyek Dikelola</p>
            <div class="w-full h-1 bg-slate-100 rounded-full mt-4"><div class="h-full bg-indigo-500 rounded-full" style="width: 85%"></div></div>
        </div>

        <!-- Talent Stat -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm relative overflow-hidden group hover:border-purple-200 transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition-all text-purple-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            <p class="text-xl sm:text-2xl font-black text-slate-800">{{ $stats['total_talents'] }}</p>
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mt-1">Talent Pool</p>
            <div class="w-full h-1 bg-slate-100 rounded-full mt-4"><div class="h-full bg-purple-500 rounded-full" style="width: 50%"></div></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main: Recent Projects -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-black text-slate-800">Proyek Terbaru</h2>
                        <p class="text-xs text-slate-500 mt-1">Status dan timeline proyek yang sedang berjalan.</p>
                    </div>
                    <a href="{{ route('admin.projects.index') }}" class="text-xs font-bold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition">Lihat Detail</a>
                </div>
                
                @if($recentProjects->isEmpty())
                    <div class="px-6 py-12 text-center">
                        <p class="text-sm text-slate-400 font-semibold">Belum ada data proyek.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-50">
                        @foreach($recentProjects as $project)
                            <div class="px-3 sm:px-6 py-4 flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center hover:bg-slate-50 transition border-l-4 border-transparent hover:border-indigo-500">
                                <div>
                                    <h3 class="font-bold text-slate-800 text-sm mb-1">{{ $project->title }}</h3>
                                    <div class="flex items-center gap-2 text-xs text-slate-500 font-medium">
                                        <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg> {{ $project->client_name ?? '-' }}</span>
                                        <span>•</span>
                                        <span class="text-emerald-600 font-bold">Rp {{ number_format($project->revenue, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider rounded-lg {{ $project->is_active ? 'bg-emerald-50 border border-emerald-100 text-emerald-700' : 'bg-slate-100 border border-slate-200 text-slate-600' }}">
                                        @if($project->is_active)<span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>@endif
                                        {{ $project->is_active ? 'Active' : 'Archived' }}
                                    </span>
                                    <a href="{{ route('admin.projects.show', $project) }}" class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:text-indigo-600 hover:border-indigo-200 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar: Top Talents & Messages -->
        <div class="space-y-6">
            <!-- Top Talents -->
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    <h2 class="text-sm font-black text-slate-800">Top Freelancer Talent</h2>
                </div>
                <div class="p-5 space-y-4">
                    @forelse($topTalents as $t)
                        <div class="flex items-center gap-3 group">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center text-slate-600 font-bold group-hover:bg-indigo-50 group-hover:text-indigo-600 transition">
                                {{ strtoupper(substr($t->name, 0, 1)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-bold text-slate-800 truncate">{{ $t->name }}</p>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ $t->role }}</p>
                            </div>
                            <span class="text-xs font-black text-indigo-700 bg-indigo-50 px-2 py-1 rounded-lg border border-indigo-100">{{ $t->assignments_count }} PJ</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500 text-center">Belum ada data talent bekerja.</p>
                    @endforelse
                </div>
            </div>

            <!-- Messages Inbox -->
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <h2 class="text-sm font-black text-slate-800">Inbox Pesan</h2>
                    </div>
                    @if($stats['unread_messages'] > 0)
                        <span class="flex h-2.5 w-2.5 relative">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500"></span>
                        </span>
                    @endif
                </div>
                <div class="divide-y divide-slate-50 max-h-[300px] overflow-y-auto">
                    @forelse($recentMessages as $msg)
                        <a href="{{ route('admin.messages.show', $msg) }}" class="block px-5 py-4 hover:bg-slate-50 transition border-l-2 {{ !$msg->is_read ? 'border-primary-500 bg-primary-50/30' : 'border-transparent' }}">
                            <div class="flex items-center justify-between mb-1">
                                <h4 class="text-xs font-bold {{ !$msg->is_read ? 'text-slate-900' : 'text-slate-700' }}">{{ $msg->name }}</h4>
                                <span class="text-[9px] font-bold text-slate-400 uppercase">{{ $msg->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs text-slate-500 truncate">{{ Str::limit($msg->message, 45) }}</p>
                        </a>
                    @empty
                        <div class="p-5 text-center">
                            <p class="text-xs text-slate-400 font-semibold">Tidal ada pesan masuk.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
