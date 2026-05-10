@extends('admin.layouts.app')

@section('title', 'Talent Pool')
@section('page-title', 'Talent Pool')

@section('content')

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
        <div>
            <h1 class="text-2xl font-black text-slate-800">Talent Pool</h1>
            <p class="text-sm text-slate-500 mt-1">Daftar freelancer & vendor aktif yang siap diassign ke proyek Anda.</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('admin.freelancer-candidates.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-600 text-sm font-semibold rounded-xl hover:bg-slate-50 transition shadow-sm">
                <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Pool Kandidat
            </a>
            <button onclick="document.getElementById('addTalentModal').classList.remove('hidden')"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 text-white text-sm font-bold rounded-xl hover:bg-primary-700 transition shadow-md shadow-primary-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                + Tambah Talent
            </button>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Total Talent</p>
            <p class="text-2xl font-black text-slate-800">{{ $talents->total() }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Tersedia</p>
            <p class="text-2xl font-black text-emerald-600">{{ $talents->getCollection()->where('is_available', true)->count() }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Sedang Busy</p>
            <p class="text-2xl font-black text-amber-600">{{ $talents->getCollection()->where('is_available', false)->count() }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4">
            <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Total Assignment</p>
            <p class="text-2xl font-black text-primary-600">{{ $talents->getCollection()->sum('assignments_count') }}</p>
        </div>
    </div>

    <!-- Talent Cards Grid -->
    @if($talents->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm py-20 text-center flex flex-col items-center">
            <div class="w-16 h-16 bg-primary-50 rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <h3 class="font-bold text-slate-700 mb-1">Talent Pool Masih Kosong</h3>
            <p class="text-sm text-slate-500 max-w-sm">Tambahkan freelancer atau rekrut dari Pool Kandidat untuk membangun tim Anda.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($talents as $talent)
            @php
                $activeAssignments = $talent->assignments->filter(fn($a) => $a->project);
                $isOnProject = $activeAssignments->count() > 0;
            @endphp
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden hover:shadow-md hover:border-primary-100 transition-all flex flex-col group">
                <div class="p-5 flex-1">
                    <div class="flex items-start justify-between mb-3">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-primary-500 to-blue-600 flex items-center justify-center text-white font-black text-xl shrink-0">
                            {{ strtoupper(substr($talent->name, 0, 1)) }}
                        </div>
                        @if($talent->is_available && !$isOnProject)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse inline-block"></span> Available
                            </span>
                        @elseif($isOnProject)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-sky-50 text-sky-700 border border-sky-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-sky-500 inline-block"></span> On Project
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-red-50 text-red-600 border border-red-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 inline-block"></span> Busy
                            </span>
                        @endif
                    </div>

                    <h3 class="font-bold text-slate-800 text-base leading-tight">{{ $talent->name }}</h3>
                    <p class="text-xs font-bold text-primary-600 uppercase tracking-wider mt-0.5 mb-3">{{ $talent->role }}</p>

                    <!-- Active Contracts -->
                    @if($isOnProject)
                        <div class="mb-3 space-y-1.5">
                            @foreach($activeAssignments->take(2) as $assignment)
                                <div class="flex items-center gap-2 bg-sky-50 border border-sky-100 rounded-lg px-2.5 py-1.5">
                                    <svg class="w-3 h-3 text-sky-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    <span class="text-[11px] font-semibold text-sky-700 truncate">{{ $assignment->project->client_name ?? $assignment->project->title ?? '—' }}</span>
                                    @if($assignment->end_date)
                                        <span class="ml-auto text-[10px] text-sky-500 shrink-0">s/d {{ $assignment->end_date->format('d M') }}</span>
                                    @endif
                                </div>
                            @endforeach
                            @if($activeAssignments->count() > 2)
                                <p class="text-[10px] text-slate-500 text-center">+{{ $activeAssignments->count() - 2 }} proyek lainnya</p>
                            @endif
                        </div>
                    @endif

                    <div class="space-y-2 text-sm">
                        @if($talent->rate)
                            <div class="flex items-center gap-2 text-slate-600">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="font-semibold text-slate-700 text-xs">Rp {{ number_format($talent->rate, 0, ',', '.') }} / project</span>
                            </div>
                        @endif
                        @if($talent->phone)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $talent->phone) }}" target="_blank" class="flex items-center gap-2 text-emerald-600 hover:underline text-xs">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                {{ $talent->phone }}
                            </a>
                        @endif
                        <div class="flex items-center gap-2 text-slate-500 text-xs">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            {{ $talent->assignments_count }}x ikut proyek
                        </div>
                    </div>
                </div>

                <div class="px-5 py-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5">
                        @if($talent->portfolio_url)
                            <a href="{{ $talent->portfolio_url }}" target="_blank" class="w-8 h-8 flex items-center justify-center bg-white border border-slate-200 text-slate-500 hover:text-primary-600 hover:border-primary-200 rounded-lg transition" title="Portofolio">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        @else
                            <div class="w-8 h-8"></div>
                        @endif
                        <button onclick="openTalentEdit({{ $talent->id }}, {{ json_encode(['name'=>$talent->name,'role'=>$talent->role,'phone'=>$talent->phone,'portfolio_url'=>$talent->portfolio_url,'rate'=>$talent->rate,'notes'=>$talent->notes,'is_available'=>$talent->is_available]) }})"
                            class="w-8 h-8 flex items-center justify-center bg-white border border-slate-200 text-slate-500 hover:text-primary-600 hover:border-primary-200 rounded-lg transition" title="Edit">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </button>
                        <form action="{{ route('admin.talents.destroy', $talent) }}" method="POST" onsubmit="return confirm('Hapus talent dari pool?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="w-8 h-8 flex items-center justify-center bg-white border border-slate-200 text-slate-400 hover:text-red-600 hover:border-red-200 rounded-lg transition" title="Hapus">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                    <a href="{{ route('admin.talents.show', $talent) }}" class="text-[10px] font-bold text-primary-600 hover:text-primary-800 flex items-center gap-1 bg-primary-50 hover:bg-primary-100 px-2.5 py-1.5 rounded-lg transition">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        @if($talents->hasPages())
            <div class="mt-2">{{ $talents->links() }}</div>
        @endif
    @endif
</div>

<!-- Add Talent Modal -->
<div id="addTalentModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-slate-800">Tambah Talent Baru</h3>
            <button onclick="document.getElementById('addTalentModal').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-200 text-slate-500 hover:bg-slate-300 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="addTalentForm" action="{{ route('admin.talents.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 focus:bg-white transition">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Role / Posisi *</label>
                    <input type="text" name="role" required placeholder="Fullstack, UI/UX..." class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Rate / Fee</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-sm text-slate-400 font-semibold">Rp</span>
                        <input type="text" name="rate" class="rupiah-talent w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 focus:bg-white transition" placeholder="5.000.000">
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">No. WhatsApp</label>
                    <input type="text" name="phone" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">URL Portofolio</label>
                    <input type="url" name="portfolio_url" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 focus:bg-white transition">
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="document.getElementById('addTalentModal').classList.add('hidden')" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-primary-600 rounded-xl hover:bg-primary-700 transition shadow-sm">Simpan Talent</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Talent Modal -->
<div id="editTalentModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 bg-amber-50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-slate-800">Edit Talent</h3>
            <button onclick="document.getElementById('editTalentModal').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-200 text-slate-500 hover:bg-slate-300 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="editTalentForm" action="" method="POST" class="p-6 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Nama Lengkap *</label>
                <input type="text" id="et_name" name="name" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:bg-white transition">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Role *</label>
                    <input type="text" id="et_role" name="role" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Rate / Fee</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-3 flex items-center text-sm text-slate-400 font-semibold">Rp</span>
                        <input type="text" id="et_rate" name="rate" class="rupiah-talent w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:bg-white transition">
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">No. WhatsApp</label>
                    <input type="text" id="et_phone" name="phone" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">URL Portofolio</label>
                    <input type="url" id="et_portfolio_url" name="portfolio_url" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 focus:bg-white transition">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Status Ketersediaan</label>
                <select id="et_is_available" name="is_available" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-amber-500 focus:bg-white transition">
                    <option value="1">Available (Tersedia)</option>
                    <option value="0">Busy (Tidak Tersedia)</option>
                </select>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="document.getElementById('editTalentModal').classList.add('hidden')" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-amber-600 rounded-xl hover:bg-amber-700 transition shadow-sm">Update Talent</button>
            </div>
        </form>
    </div>
</div>

<!-- Contract Detail Modal -->
<div id="contractDetailModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 bg-sky-50 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Detail Kontrak Aktif</h3>
                <p class="text-xs text-slate-500 mt-0.5">Timeline & informasi kontrak proyek yang sedang berjalan</p>
            </div>
            <button onclick="document.getElementById('contractDetailModal').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-200 text-slate-500 hover:bg-slate-300 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div id="contractDetailContent" class="p-6 space-y-4 max-h-[60vh] overflow-y-auto"></div>
    </div>
</div>

@push('scripts')
<script>
function formatRupiahLive(input) {
    input.addEventListener('input', function() {
        let val = this.value.replace(/[^0-9]/g, '');
        this.value = val ? val.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';
    });
    input.closest('form').addEventListener('submit', function() {
        if (!input.name) return;
        let raw = input.value.replace(/[^0-9]/g, '');
        let hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = input.name;
        hidden.value = raw;
        this.appendChild(hidden);
        input.name = '';
    });
}

document.querySelectorAll('.rupiah-talent').forEach(el => formatRupiahLive(el));

function openTalentEdit(id, data) {
    const form = document.getElementById('editTalentForm');
    form.action = `/admin/talents/${id}`;
    document.getElementById('et_name').value = data.name || '';
    document.getElementById('et_role').value = data.role || '';
    document.getElementById('et_phone').value = data.phone || '';
    document.getElementById('et_portfolio_url').value = data.portfolio_url || '';
    document.getElementById('et_is_available').value = data.is_available ? '1' : '0';
    const rateFormatted = data.rate ? parseFloat(data.rate).toLocaleString('id-ID') : '';
    document.getElementById('et_rate').value = rateFormatted;
    document.getElementById('editTalentModal').classList.remove('hidden');
}

function openContractDetail(assignments) {
    const content = document.getElementById('contractDetailContent');
    content.innerHTML = '';

    assignments.forEach(a => {
        const card = document.createElement('div');
        card.className = 'bg-sky-50 border border-sky-100 rounded-2xl p-4';

        const fee = a.fee ? 'Rp ' + parseFloat(a.fee).toLocaleString('id-ID') : '-';
        const startDate = a.start_date ? new Date(a.start_date).toLocaleDateString('id-ID', {day:'numeric',month:'long',year:'numeric'}) : 'Tidak ditentukan';
        const endDate = a.end_date ? new Date(a.end_date).toLocaleDateString('id-ID', {day:'numeric',month:'long',year:'numeric'}) : 'Tidak ditentukan';
        const projectTitle = a.project ? a.project.title : 'Proyek tidak ditemukan';

        card.innerHTML = `
            <div class="flex justify-between items-start mb-3">
                <div>
                    <p class="font-bold text-slate-800">${projectTitle}</p>
                    <p class="text-xs text-sky-600 font-semibold uppercase tracking-wider mt-0.5">Kontrak Aktif</p>
                </div>
                <span class="text-sm font-extrabold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-1 rounded-lg">${fee}</span>
            </div>
            ${a.deliverables ? `<p class="text-xs text-slate-600 mb-3 leading-relaxed">${a.deliverables}</p>` : ''}
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-white rounded-xl p-2.5 text-center border border-sky-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Mulai</p>
                    <p class="text-xs font-semibold text-slate-700">${startDate}</p>
                </div>
                <div class="bg-white rounded-xl p-2.5 text-center border border-sky-100">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Selesai</p>
                    <p class="text-xs font-semibold text-slate-700">${endDate}</p>
                </div>
            </div>
        `;
        content.appendChild(card);
    });

    document.getElementById('contractDetailModal').classList.remove('hidden');
}
</script>
@endpush

@endsection
