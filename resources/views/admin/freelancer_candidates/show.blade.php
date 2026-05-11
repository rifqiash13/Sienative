@extends('admin.layouts.app')

@section('title', $freelancerCandidate->name . ' - Kandidat Freelancer')
@section('page-title', 'Detail Kandidat: ' . $freelancerCandidate->name)

@section('content')
@php
    $statusColors = ['candidate' => 'bg-sky-50 text-sky-700 border-sky-200', 'hired' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'rejected' => 'bg-red-50 text-red-600 border-red-200'];
    $statusLabels = ['candidate' => 'Kandidat Aktif', 'hired' => 'Sudah Direkrut', 'rejected' => 'Ditolak'];
    $scoreColor = $score >= 80 ? 'from-emerald-500 to-green-400' : ($score >= 60 ? 'from-blue-500 to-indigo-400' : ($score >= 40 ? 'from-amber-500 to-yellow-400' : 'from-slate-400 to-slate-300'));
    $scoreBg = $score >= 80 ? 'bg-emerald-50 text-emerald-700' : ($score >= 60 ? 'bg-blue-50 text-blue-700' : ($score >= 40 ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600'));
    $scoreLabel = $score >= 80 ? 'Sangat Direkomendasikan' : ($score >= 60 ? 'Direkomendasikan' : ($score >= 40 ? 'Cukup Layak' : 'Perlu Evaluasi'));
@endphp

<div class="space-y-6">
    <!-- Back + Actions -->
    <div class="flex items-center justify-between flex-wrap gap-3">
        <a href="{{ route('admin.freelancer-candidates.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-slate-800 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Pool Kandidat
        </a>
        <div class="flex items-center gap-2">
            @if($freelancerCandidate->status === 'candidate')
                <form action="{{ route('admin.freelancer-candidates.promote', $freelancerCandidate) }}" method="POST" onsubmit="return confirm('Rekrut {{ addslashes($freelancerCandidate->name) }} ke Talent Pool?')">
                    @csrf @method('PATCH')
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 text-white text-sm font-bold rounded-xl hover:bg-emerald-700 transition shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                        Rekrut ke Talent Pool
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- LEFT: Profile + Score -->
        <div class="space-y-5">
            <!-- Profile Card -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                <div class="text-center mb-6">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-black text-3xl mx-auto mb-4">
                        {{ strtoupper(substr($freelancerCandidate->name, 0, 1)) }}
                    </div>
                    <h2 class="text-xl font-black text-slate-800">{{ $freelancerCandidate->name }}</h2>
                    <p class="text-sm font-bold text-indigo-600 uppercase tracking-wider mt-1">{{ $freelancerCandidate->role }}</p>
                    <span class="inline-flex mt-2 px-3 py-1 rounded-full text-xs font-bold border {{ $statusColors[$freelancerCandidate->status] ?? '' }}">
                        {{ $statusLabels[$freelancerCandidate->status] ?? $freelancerCandidate->status }}
                    </span>
                </div>

                <div class="space-y-3 border-t border-slate-100 pt-5">
                    @if($freelancerCandidate->rate_min || $freelancerCandidate->rate_max)
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500">Rate</span>
                            <span class="text-sm font-bold text-slate-800">
                                @if($freelancerCandidate->rate_min && $freelancerCandidate->rate_max)
                                    Rp {{ number_format($freelancerCandidate->rate_min, 0, ',', '.') }} – Rp {{ number_format($freelancerCandidate->rate_max, 0, ',', '.') }}
                                @elseif($freelancerCandidate->rate_max)
                                    s.d. Rp {{ number_format($freelancerCandidate->rate_max, 0, ',', '.') }}
                                @endif
                            </span>
                        </div>
                    @endif
                    @if($freelancerCandidate->phone)
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500">WhatsApp</span>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $freelancerCandidate->phone) }}" target="_blank" class="text-sm font-semibold text-emerald-600 hover:underline">{{ $freelancerCandidate->phone }}</a>
                        </div>
                    @endif
                    @if($freelancerCandidate->email)
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500">Email</span>
                            <a href="mailto:{{ $freelancerCandidate->email }}" class="text-sm font-semibold text-primary-600 hover:underline">{{ $freelancerCandidate->email }}</a>
                        </div>
                    @endif
                    @if($freelancerCandidate->source)
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500">Sumber</span>
                            <span class="text-sm font-semibold text-slate-700">{{ $freelancerCandidate->source }}</span>
                        </div>
                    @endif
                    @if($freelancerCandidate->portfolio_url)
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500">Portofolio</span>
                            <a href="{{ $freelancerCandidate->portfolio_url }}" target="_blank" class="text-sm font-semibold text-indigo-600 hover:underline">Buka Link</a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- AI Score Card -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="bg-gradient-to-br {{ $scoreColor }} p-5 text-white text-center">
                    <p class="text-[10px] font-black uppercase tracking-widest opacity-80 mb-1">Skor Rekomendasi</p>
                    <p class="text-5xl font-black">{{ $score }}</p>
                    <p class="text-sm font-semibold opacity-90 mt-1">/100 — {{ $scoreLabel }}</p>
                </div>
                <div class="p-4">
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-3">Komponen Skor</p>
                    <div class="space-y-2.5">
                        @foreach($scoreBreakdown as $item)
                            <div>
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-[11px] font-medium text-slate-600">{{ $item['label'] }}</span>
                                    <span class="text-[11px] font-black {{ $item['earned'] > 0 ? 'text-emerald-600' : 'text-slate-300' }}">{{ $item['earned'] }}/{{ $item['max'] }}</span>
                                </div>
                                <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="{{ $item['earned'] > 0 ? 'bg-emerald-500' : 'bg-slate-200' }} h-full rounded-full" style="width: {{ $item['max'] > 0 ? ($item['earned'] / $item['max'] * 100) : 0 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-100 bg-slate-50 rounded-xl p-3">
                        <p class="text-[10px] text-slate-500 font-semibold leading-relaxed">
                            <strong>Cara kerja skor:</strong> Sistem menilai kelengkapan profil (portofolio, kontak), sumber kandidat (LinkedIn/Referral lebih dipercaya), range rate (rate kompetitif lebih bernilai), dan status aktif. Skor ≥80 = sangat direkomendasikan untuk direkrut.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT: Detail Info -->
        <div class="lg:col-span-2 space-y-5">
            <!-- Skills -->
            @if($freelancerCandidate->skills)
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                    <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Keahlian / Skills</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(',', $freelancerCandidate->skills) as $skill)
                            <span class="px-3 py-1.5 bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-bold rounded-xl">{{ trim($skill) }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Match Analysis (example with dummy project fields) -->
            <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-2xl border border-indigo-100 p-6">
                <h3 class="text-[10px] font-black text-indigo-600 uppercase tracking-widest mb-2">Analisis Kecocokan Proyek</h3>
                <p class="text-sm text-slate-600 mb-4">Berdasarkan profil kandidat ini, berikut analisis potensi kecocokan dengan jenis proyek:</p>
                <div class="space-y-3">
                    @php
                        $skills = strtolower($freelancerCandidate->skills ?? '');
                        $matches = [
                            ['type' => 'Website / Company Profile',  'match' => (str_contains($skills,'html') || str_contains($skills,'css') || str_contains($skills,'react') || str_contains($skills,'vue')) ? 'high' : 'low'],
                            ['type' => 'Web App / ERP',              'match' => (str_contains($skills,'laravel') || str_contains($skills,'backend') || str_contains($skills,'php') || str_contains($skills,'node')) ? 'high' : 'medium'],
                            ['type' => 'Mobile App',                 'match' => (str_contains($skills,'flutter') || str_contains($skills,'react native') || str_contains($skills,'swift') || str_contains($skills,'kotlin')) ? 'high' : 'low'],
                            ['type' => 'UI/UX Design',               'match' => (str_contains($skills,'figma') || str_contains($skills,'ui') || str_contains($skills,'ux') || str_contains($skills,'design')) ? 'high' : 'low'],
                        ];
                    @endphp
                    @foreach($matches as $m)
                        @php
                            $mc = $m['match'] === 'high' ? 'text-emerald-700 bg-emerald-50 border-emerald-200' : ($m['match'] === 'medium' ? 'text-amber-700 bg-amber-50 border-amber-200' : 'text-slate-500 bg-slate-100 border-slate-200');
                            $ml = ['high' => 'Cocok', 'medium' => 'Mungkin Cocok', 'low' => 'Kurang Cocok'][$m['match']];
                        @endphp
                        <div class="flex items-center justify-between bg-white rounded-xl border border-slate-100 px-4 py-2.5">
                            <span class="text-sm font-medium text-slate-700">{{ $m['type'] }}</span>
                            <span class="text-[10px] font-black px-2 py-0.5 rounded-full border {{ $mc }}">{{ $ml }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Notes -->
            @if($freelancerCandidate->notes)
                <div class="bg-white rounded-2xl border border-amber-100 shadow-sm p-6">
                    <h3 class="text-[10px] font-black text-amber-600 uppercase tracking-widest mb-3">Catatan Internal</h3>
                    <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-wrap">{{ $freelancerCandidate->notes }}</p>
                </div>
            @endif

            <!-- Edit Quick Form -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-3 sm:px-6 py-4 border-b border-slate-100 bg-slate-50">
                    <h3 class="text-sm font-bold text-slate-800">Edit Data Kandidat</h3>
                </div>
                <form action="{{ route('admin.freelancer-candidates.update', $freelancerCandidate) }}" method="POST" class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf @method('PATCH')
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Nama</label>
                        <input type="text" name="name" value="{{ $freelancerCandidate->name }}" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Role</label>
                        <input type="text" name="role" value="{{ $freelancerCandidate->role }}" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">WhatsApp</label>
                        <input type="text" name="phone" value="{{ $freelancerCandidate->phone }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Email</label>
                        <input type="email" name="email" value="{{ $freelancerCandidate->email }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition">
                            <option value="candidate" {{ $freelancerCandidate->status === 'candidate' ? 'selected' : '' }}>Kandidat Aktif</option>
                            <option value="hired" {{ $freelancerCandidate->status === 'hired' ? 'selected' : '' }}>Sudah Direkrut</option>
                            <option value="rejected" {{ $freelancerCandidate->status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Sumber</label>
                        <select name="source" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition">
                            <option value="">-- Pilih --</option>
                            @foreach($sourcesOptions as $s)<option value="{{ $s }}" {{ $freelancerCandidate->source === $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Skills</label>
                        <input type="text" name="skills" value="{{ $freelancerCandidate->skills }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Catatan Internal</label>
                        <textarea name="notes" rows="3" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition">{{ $freelancerCandidate->notes }}</textarea>
                    </div>
                    <div class="sm:col-span-2 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-primary-600 rounded-xl hover:bg-primary-700 transition">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
