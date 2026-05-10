@extends('admin.layouts.app')

@section('title', 'Pool Kandidat Freelancer')
@section('page-title', 'Pool Kandidat Freelancer')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Pool Kandidat Freelancer</h1>
            <p class="text-sm text-slate-500 mt-1">Database calon freelancer yang belum direkrut. Rekrut ke Talent Pool saat ada proyek.</p>
        </div>
        <button onclick="document.getElementById('addCandidateModal').classList.remove('hidden')"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-xl hover:bg-indigo-700 transition shadow-md shadow-indigo-200 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
            + Tambah Kandidat
        </button>
    </div>

    <!-- Filter/Search Bar -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
        <form method="GET" action="{{ route('admin.freelancer-candidates.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, role, atau skill..."
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition">
            </div>
            <select name="status" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-600 focus:outline-none focus:border-indigo-500 transition">
                <option value="">Semua Status</option>
                <option value="candidate" {{ request('status') == 'candidate' ? 'selected' : '' }}>Kandidat Aktif</option>
                <option value="hired" {{ request('status') == 'hired' ? 'selected' : '' }}>Sudah Direkrut</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
            <select name="sort" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-600 focus:outline-none focus:border-indigo-500 transition">
                <option value="">Urutkan: Terbaru</option>
                <option value="score" {{ request('sort') == 'score' ? 'selected' : '' }}>Urutkan: Skor Terbaik</option>
            </select>
            <button type="submit" class="px-5 py-2.5 bg-slate-800 text-white text-sm font-bold rounded-xl hover:bg-slate-700 transition">Filter</button>
            @if(request()->hasAny(['search', 'status', 'sort']))
                <a href="{{ route('admin.freelancer-candidates.index') }}" class="px-4 py-2.5 bg-slate-100 text-slate-600 text-sm font-semibold rounded-xl hover:bg-slate-200 transition text-center">Reset</a>
            @endif
        </form>
    </div>

    <!-- Candidate Cards Grid -->
    @if($candidates->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm py-20 text-center flex flex-col items-center">
            <div class="w-16 h-16 bg-indigo-50 rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <h3 class="font-bold text-slate-700 mb-1">Belum Ada Kandidat</h3>
            <p class="text-sm text-slate-500 max-w-sm">Mulai bangun database kandidat freelancer Anda. Klik "+ Tambah Kandidat" untuk memulai.</p>
        </div>
    @else
        @php
            // Sort by score if requested
            $sortedCandidates = $candidates->getCollection()->map(function($c) {
                $score = 0;
                if($c->portfolio_url) $score += 20;
                if($c->phone) $score += 15;
                if($c->email) $score += 10;
                if($c->skills) $score += 20;
                if($c->source === 'LinkedIn' || $c->source === 'Referral') $score += 20;
                else if($c->source) $score += 5;
                if($c->rate_max) {
                    if($c->rate_max <= 5000000) $score += 25;
                    else if($c->rate_max <= 10000000) $score += 15;
                    else $score += 5;
                }
                if($c->status === 'candidate') $score += 10;
                $c->score = min($score, 100);
                return $c;
            });

            if(request('sort') === 'score') {
                $sortedCandidates = $sortedCandidates->sortByDesc('score');
            }
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($sortedCandidates as $candidate)
            @php
                $statusColors = ['candidate' => 'bg-sky-50 text-sky-700 border-sky-200', 'hired' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'rejected' => 'bg-red-50 text-red-600 border-red-200'];
                $statusLabels = ['candidate' => 'Kandidat Aktif', 'hired' => 'Sudah Direkrut', 'rejected' => 'Ditolak'];
                $score = $candidate->score ?? 0;
                $scoreColor = $score >= 80 ? 'text-emerald-600 bg-emerald-50' : ($score >= 60 ? 'text-blue-600 bg-blue-50' : ($score >= 40 ? 'text-amber-600 bg-amber-50' : 'text-slate-500 bg-slate-100'));
                $scoreBarColor = $score >= 80 ? 'bg-emerald-500' : ($score >= 60 ? 'bg-blue-500' : ($score >= 40 ? 'bg-amber-500' : 'bg-slate-400'));
            @endphp
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-md hover:border-indigo-100 transition-all flex flex-col group">
                <div class="p-5 flex-1">
                    <!-- Header card -->
                    <div class="flex items-start justify-between mb-3">
                        <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-black text-lg shrink-0">
                            {{ strtoupper(substr($candidate->name, 0, 1)) }}
                        </div>
                        <span class="inline-flex px-2.5 py-1 rounded-lg text-[10px] font-black uppercase tracking-wider border {{ $statusColors[$candidate->status] ?? 'bg-slate-50 text-slate-500' }}">
                            {{ $statusLabels[$candidate->status] ?? $candidate->status }}
                        </span>
                    </div>

                    <h3 class="font-bold text-slate-800 text-base leading-tight">{{ $candidate->name }}</h3>
                    <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wider mt-0.5 mb-2">{{ $candidate->role }}</p>

                    <!-- AI Score Bar -->
                    <div class="mb-3 p-2.5 rounded-xl {{ $scoreColor }} border border-current/10">
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-[10px] font-bold uppercase tracking-wider">Skor Rekomendasi</span>
                            <span class="text-sm font-black">{{ $score }}/100</span>
                        </div>
                        <div class="h-1.5 w-full bg-black/10 rounded-full overflow-hidden">
                            <div class="{{ $scoreBarColor }} h-full rounded-full transition-all" style="width: {{ $score }}%"></div>
                        </div>
                    </div>

                    @if($candidate->skills)
                        <div class="flex flex-wrap gap-1.5 mb-3">
                            @foreach(array_slice(explode(',', $candidate->skills), 0, 4) as $skill)
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md bg-slate-100 text-slate-600">{{ trim($skill) }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="space-y-1.5 text-sm text-slate-600">
                        @if($candidate->rate_min || $candidate->rate_max)
                            <div class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="font-semibold text-slate-700 text-xs">
                                    @if($candidate->rate_min && $candidate->rate_max)
                                        Rp {{ number_format($candidate->rate_min, 0, ',', '.') }} – Rp {{ number_format($candidate->rate_max, 0, ',', '.') }}
                                    @elseif($candidate->rate_min)
                                        Mulai Rp {{ number_format($candidate->rate_min, 0, ',', '.') }}
                                    @else
                                        s.d. Rp {{ number_format($candidate->rate_max, 0, ',', '.') }}
                                    @endif
                                </span>
                            </div>
                        @endif
                        @if($candidate->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $candidate->phone) }}" target="_blank" class="flex items-center gap-2 text-emerald-600 hover:underline">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span class="text-xs">{{ $candidate->phone }}</span>
                            </a>
                        @endif
                        @if($candidate->source)
                            <div class="flex items-center gap-1.5 text-xs text-slate-500">
                                <span>📌</span><span>{{ $candidate->source }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Card Footer Actions -->
                <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5">
                        @if($candidate->portfolio_url)
                            <a href="{{ $candidate->portfolio_url }}" target="_blank" class="w-8 h-8 flex items-center justify-center bg-white border border-slate-200 text-slate-500 hover:text-indigo-600 hover:border-indigo-200 rounded-lg transition" title="Portofolio">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        @endif
                        <button onclick="openEditModal({{ $candidate->id }}, {{ json_encode($candidate) }})"
                            class="w-8 h-8 flex items-center justify-center bg-white border border-slate-200 text-slate-500 hover:text-primary-600 hover:border-primary-200 rounded-lg transition" title="Edit">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </button>
                        <form action="{{ route('admin.freelancer-candidates.destroy', $candidate) }}" method="POST" onsubmit="return confirm('Hapus kandidat ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-8 h-8 flex items-center justify-center bg-white border border-slate-200 text-slate-400 hover:text-red-600 hover:border-red-200 rounded-lg transition" title="Hapus">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>

                    @if($candidate->status === 'candidate')
                        <form action="{{ route('admin.freelancer-candidates.promote', $candidate) }}" method="POST" onsubmit="return confirm('Rekrut {{ addslashes($candidate->name) }} ke Talent Pool?')">
                            @csrf @method('PATCH')
                            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-emerald-600 text-white text-xs font-bold rounded-lg hover:bg-emerald-700 transition shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                                Rekrut ke Pool
                            </button>
                        </form>
                    @elseif($candidate->status === 'hired')
                        <span class="text-xs font-semibold text-emerald-600 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Di Talent Pool
                        </span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        @if($candidates->hasPages())
            <div class="mt-2">{{ $candidates->links() }}</div>
        @endif
    @endif
</div>

<!-- Add Candidate Modal -->
<div id="addCandidateModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden max-h-[90vh] flex flex-col">
        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center shrink-0">
            <h3 class="text-lg font-bold text-slate-800">Tambah Kandidat Freelancer</h3>
            <button onclick="document.getElementById('addCandidateModal').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-200 text-slate-500 hover:bg-slate-300 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('admin.freelancer-candidates.store') }}" method="POST" class="p-6 overflow-y-auto">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Nama Lengkap *</label>
                    <input type="text" name="name" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Role / Spesialisasi *</label>
                    <input type="text" name="role" required placeholder="Frontend Dev, UI/UX, Backend..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Sumber</label>
                    <select name="source" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500 focus:bg-white transition">
                        <option value="">-- Pilih Sumber --</option>
                        @foreach($sourcesOptions as $s)<option value="{{ $s }}">{{ $s }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">No. WhatsApp</label>
                    <input type="text" name="phone" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Email</label>
                    <input type="email" name="email" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Rate Min</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-sm text-slate-400 font-semibold">Rp</span>
                        <input type="text" name="rate_min" data-raw-name="rate_min" placeholder="3.000.000" class="rupiah-candidate w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:bg-white transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Rate Max</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-sm text-slate-400 font-semibold">Rp</span>
                        <input type="text" name="rate_max" data-raw-name="rate_max" placeholder="8.000.000" class="rupiah-candidate w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:bg-white transition">
                    </div>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">URL Portofolio / LinkedIn</label>
                    <input type="url" name="portfolio_url" placeholder="https://..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:bg-white transition">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Skills (pisahkan dengan koma)</label>
                    <input type="text" name="skills" placeholder="React, Laravel, Figma, PostgreSQL..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:bg-white transition">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Catatan Internal</label>
                    <textarea name="notes" rows="3" placeholder="Kesan wawancara, area kelemahan, catatan penting..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:bg-white transition"></textarea>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6 pt-5 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('addCandidateModal').classList.add('hidden')" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-sm">Simpan Kandidat</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Candidate Modal -->
<div id="editCandidateModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden max-h-[90vh] flex flex-col">
        <div class="px-6 py-5 border-b border-slate-100 bg-amber-50 flex justify-between items-center shrink-0">
            <h3 class="text-lg font-bold text-slate-800">Edit Kandidat Freelancer</h3>
            <button onclick="document.getElementById('editCandidateModal').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-200 text-slate-500 hover:bg-slate-300 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="editCandidateForm" action="" method="POST" class="p-6 overflow-y-auto">
            @csrf @method('PATCH')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Nama Lengkap *</label>
                    <input type="text" id="edit_name" name="name" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Role *</label>
                    <input type="text" id="edit_role" name="role" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Sumber</label>
                    <select id="edit_source" name="source" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:bg-white transition">
                        <option value="">-- Pilih Sumber --</option>
                        @foreach($sourcesOptions as $s)<option value="{{ $s }}">{{ $s }}</option>@endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">No. WhatsApp</label>
                    <input type="text" id="edit_phone" name="phone" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Email</label>
                    <input type="email" id="edit_email" name="email" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Rate Min</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-sm text-slate-400 font-semibold">Rp</span>
                        <input type="text" id="edit_rate_min" name="rate_min" class="rupiah-candidate w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:bg-white transition">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Rate Max</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-sm text-slate-400 font-semibold">Rp</span>
                        <input type="text" id="edit_rate_max" name="rate_max" class="rupiah-candidate w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:bg-white transition">
                    </div>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">URL Portofolio / LinkedIn</label>
                    <input type="url" id="edit_portfolio_url" name="portfolio_url" placeholder="https://..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:bg-white transition">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Skills</label>
                    <input type="text" id="edit_skills" name="skills" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:bg-white transition">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Status</label>
                    <select id="edit_status" name="status" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:bg-white transition">
                        <option value="candidate">Kandidat Aktif</option>
                        <option value="hired">Sudah Direkrut</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Catatan Internal</label>
                    <textarea id="edit_notes" name="notes" rows="3" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:bg-white transition"></textarea>
                </div>
            </div>
            <div class="flex justify-end gap-3 mt-6 pt-5 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('editCandidateModal').classList.add('hidden')" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-amber-600 rounded-xl hover:bg-amber-700 transition shadow-sm">Update Kandidat</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function formatRupiahInput(input) {
    input.addEventListener('input', function() {
        let val = this.value.replace(/[^0-9]/g, '');
        this.value = val ? val.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
    });
    input.closest('form').addEventListener('submit', function() {
        let raw = input.value.replace(/[^0-9]/g, '');
        let hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = input.name;
        hidden.value = raw;
        this.appendChild(hidden);
        input.name = '';
    });
}

document.querySelectorAll('.rupiah-candidate').forEach(el => formatRupiahInput(el));

function openEditModal(id, data) {
    const form = document.getElementById('editCandidateForm');
    form.action = `/admin/freelancer-candidates/${id}`;
    document.getElementById('edit_name').value = data.name || '';
    document.getElementById('edit_role').value = data.role || '';
    document.getElementById('edit_phone').value = data.phone || '';
    document.getElementById('edit_email').value = data.email || '';
    document.getElementById('edit_portfolio_url').value = data.portfolio_url || '';
    document.getElementById('edit_skills').value = data.skills || '';
    document.getElementById('edit_notes').value = data.notes || '';
    document.getElementById('edit_status').value = data.status || 'candidate';
    document.getElementById('edit_source').value = data.source || '';

    // Format rupiah fields
    const rateMin = data.rate_min ? String(data.rate_min).replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
    const rateMax = data.rate_max ? String(data.rate_max).replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
    document.getElementById('edit_rate_min').value = rateMin;
    document.getElementById('edit_rate_max').value = rateMax;

    document.getElementById('editCandidateModal').classList.remove('hidden');
    document.getElementById('editCandidateModal').classList.add('flex');
}
</script>
@endpush

@endsection
