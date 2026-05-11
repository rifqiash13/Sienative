@extends('admin.layouts.app')

@section('title', $talent->name . ' - Talent Pool')
@section('page-title', 'Detail Talent: ' . $talent->name)

@section('content')
<div class="space-y-6">
    <!-- Back -->
    <a href="{{ route('admin.talents.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-slate-800 transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke Talent Pool
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- LEFT: Profile Card -->
        <div class="space-y-5">
            <!-- Profile -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                <div class="text-center mb-6">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-primary-500 to-blue-600 flex items-center justify-center text-white font-black text-3xl mx-auto mb-4">
                        {{ strtoupper(substr($talent->name, 0, 1)) }}
                    </div>
                    <h2 class="text-xl font-black text-slate-800">{{ $talent->name }}</h2>
                    <p class="text-sm font-bold text-primary-600 uppercase tracking-wider mt-1">{{ $talent->role }}</p>
                    @if($talent->is_available && $activeAssignments->isEmpty())
                        <span class="inline-flex items-center gap-1 mt-2 px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-full border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Available
                        </span>
                    @elseif($activeAssignments->isNotEmpty())
                        <span class="inline-flex items-center gap-1 mt-2 px-3 py-1 bg-sky-50 text-sky-700 text-xs font-bold rounded-full border border-sky-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span> On Project
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 mt-2 px-3 py-1 bg-red-50 text-red-600 text-xs font-bold rounded-full border border-red-200">Busy</span>
                    @endif
                </div>

                <div class="space-y-3 border-t border-slate-100 pt-5">
                    @if($talent->rate)
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500 font-medium">Rate / Fee</span>
                            <span class="text-sm font-bold text-slate-800">Rp {{ number_format($talent->rate, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if($talent->phone)
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500 font-medium">WhatsApp</span>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $talent->phone) }}" target="_blank" class="text-sm font-semibold text-emerald-600 hover:underline">{{ $talent->phone }}</a>
                        </div>
                    @endif
                    @if($talent->portfolio_url)
                        <div class="flex justify-between items-center">
                            <span class="text-xs text-slate-500 font-medium">Portofolio</span>
                            <a href="{{ $talent->portfolio_url }}" target="_blank" class="text-sm font-semibold text-indigo-600 hover:underline">Buka Link</a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 text-center">
                    <p class="text-2xl font-black text-primary-600">{{ $talent->assignments->count() }}</p>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-1">Total Proyek</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 text-center">
                    <p class="text-2xl font-black text-emerald-600">{{ $activeAssignments->count() }}</p>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-1">Aktif Sekarang</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 text-center col-span-2">
                    <p class="text-xl font-black text-slate-800">Rp {{ number_format($totalEarned, 0, ',', '.') }}</p>
                    <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-1">Total Fee Dibayarkan</p>
                </div>
            </div>

            @if($talent->notes)
                <div class="bg-amber-50 border border-amber-100 rounded-2xl p-4">
                    <p class="text-[10px] font-bold text-amber-600 uppercase tracking-wider mb-2">Catatan Internal</p>
                    <p class="text-sm text-amber-800 leading-relaxed">{{ $talent->notes }}</p>
                </div>
            @endif
        </div>

        <!-- RIGHT: Work History -->
        <div class="lg:col-span-2 space-y-5">
            <!-- Active Assignments -->
            @if($activeAssignments->isNotEmpty())
                <div class="bg-white rounded-2xl border border-sky-100 shadow-sm overflow-hidden">
                    <div class="bg-gradient-to-r from-sky-50 to-blue-50 px-6 py-4 border-b border-sky-100 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-sky-500 animate-pulse"></span>
                            <h3 class="font-bold text-slate-800">Kontrak Aktif Saat Ini</h3>
                        </div>
                        <span class="text-xs font-bold text-sky-700 bg-sky-100 px-2.5 py-1 rounded-full">{{ $activeAssignments->count() }} proyek</span>
                    </div>
                    <div class="divide-y divide-slate-50">
                        @foreach($activeAssignments as $a)
                        <div class="p-5">
                            <div class="flex items-start justify-between mb-3 flex-wrap gap-2">
                                <div>
                                    <h4 class="font-bold text-slate-800">{{ $a->project->title ?? '—' }}</h4>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $a->project->client_name ?? '' }}</p>
                                </div>
                                <span class="text-sm font-black text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-xl">
                                    Rp {{ number_format($a->fee, 0, ',', '.') }}
                                </span>
                            </div>
                            @if($a->deliverables)
                                <p class="text-sm text-slate-600 leading-relaxed mb-3 bg-slate-50 rounded-xl px-4 py-3">{{ $a->deliverables }}</p>
                            @endif
                            <div class="flex flex-wrap gap-3 mb-4">
                                @if($a->start_date)
                                    <div class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-center min-w-[100px]">
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Mulai</p>
                                        <p class="text-xs font-semibold text-slate-700 mt-0.5">{{ $a->start_date->format('d M Y') }}</p>
                                    </div>
                                @endif
                                @if($a->end_date)
                                    <div class="bg-white border border-amber-200 rounded-xl px-3 py-2 text-center min-w-[100px]">
                                        <p class="text-[10px] font-bold text-amber-400 uppercase tracking-wider">Deadline</p>
                                        <p class="text-xs font-semibold text-amber-700 mt-0.5">{{ $a->end_date->format('d M Y') }}</p>
                                    </div>
                                @endif
                            </div>

                            <!-- PDF Contract Upload -->
                            <div class="bg-slate-50 rounded-xl border border-slate-200 p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <p class="text-xs font-bold text-slate-600 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                                        Kontrak PDF
                                    </p>
                                    @if($a->contract_pdf_path)
                                        <a href="{{ Storage::url($a->contract_pdf_path) }}" target="_blank" class="inline-flex items-center gap-1 px-3 py-1.5 bg-sky-600 text-white text-xs font-bold rounded-lg hover:bg-sky-700 transition">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            Lihat PDF
                                        </a>
                                    @endif
                                </div>
                                @if($a->contract_pdf_path)
                                    <p class="text-[11px] text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-lg px-3 py-2 flex items-center gap-2 mb-3">
                                        <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Kontrak sudah diupload. Klik "Lihat PDF" untuk membukanya.
                                    </p>
                                @else
                                    <p class="text-[11px] text-slate-500 mb-3">Belum ada kontrak PDF. Upload di sini:</p>
                                @endif
                                <form action="{{ route('admin.projects.talents.upload-contract', [$a->project_id, $a->id]) }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
                                    @csrf
                                    <input type="file" name="contract_pdf" accept=".pdf" required class="flex-1 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300 transition">
                                    <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-bold rounded-lg hover:bg-indigo-700 transition shrink-0">Upload</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Work History -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-3 sm:px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800">Riwayat Proyek (Semua)</h3>
                    <span class="text-xs font-bold text-slate-500 bg-slate-200 px-2.5 py-1 rounded-full">{{ $talent->assignments->count() }} proyek</span>
                </div>
                @if($talent->assignments->isEmpty())
                    <div class="text-center py-12">
                        <p class="text-sm text-slate-500">Belum pernah mengerjakan proyek.</p>
                    </div>
                @else
                    <div class="divide-y divide-slate-50">
                        @foreach($talent->assignments->sortByDesc('created_at') as $a)
                        <div class="px-3 sm:px-6 py-4 flex items-start justify-between gap-4">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h4 class="font-semibold text-slate-800 text-sm">{{ $a->project->title ?? '(Proyek dihapus)' }}</h4>
                                    @php
                                        $statusColor = ['assigned' => 'bg-blue-50 text-blue-600 border-blue-100', 'completed' => 'bg-emerald-50 text-emerald-600 border-emerald-100', 'cancelled' => 'bg-red-50 text-red-600 border-red-100'][$a->status] ?? 'bg-slate-100 text-slate-600';
                                    @endphp
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full border {{ $statusColor }}">{{ ucfirst($a->status) }}</span>
                                </div>
                                @if($a->project)
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $a->project->client_name }}</p>
                                @endif
                                @if($a->deliverables)
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-1">{{ $a->deliverables }}</p>
                                @endif
                                <div class="flex gap-3 mt-2">
                                    @if($a->start_date)
                                        <span class="text-[10px] text-slate-500">{{ $a->start_date->format('d M Y') }}</span>
                                    @endif
                                    @if($a->end_date)
                                        <span class="text-[10px] text-slate-400">s/d {{ $a->end_date->format('d M Y') }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-sm font-black text-slate-800">Rp {{ number_format($a->fee, 0, ',', '.') }}</p>
                                @if($a->contract_pdf_path)
                                    <a href="{{ Storage::url($a->contract_pdf_path) }}" target="_blank" class="inline-flex items-center gap-1 mt-1 text-[10px] font-bold text-red-600 hover:underline">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                                        Kontrak PDF
                                    </a>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
