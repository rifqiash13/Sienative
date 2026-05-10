@extends('admin.layouts.app')

@section('title', 'CRM - Peluang (Pipeline)')
@section('page-title', 'Peluang Penjualan (Pipeline)')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-800">Pipeline Penjualan</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau dan kelola seluruh prospek klien Anda melalui to-do list terpusat.</p>
        </div>
        <a href="{{ route('admin.crm.leads.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 text-white text-sm font-semibold rounded-xl hover:bg-primary-700 transition shadow-sm hover:shadow-lg hover:-translate-y-0.5 duration-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Peluang Baru
        </a>
    </div>

    @if($leads->isEmpty())
        <div class="flex flex-col items-center justify-center bg-white rounded-2xl border border-slate-100 shadow-sm px-6 py-20 text-center">
            <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4 text-slate-300">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
            </div>
            <p class="text-base font-bold text-slate-700">Belum ada data peluang aktif.</p>
            <p class="text-sm text-slate-500 mt-1">Mulai tambahkan prospek klien pertama Anda ke dalam Pipeline.</p>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm flex flex-col">
            <!-- Table Header -->
            <div class="hidden sm:grid grid-cols-12 gap-4 p-4 border-b border-slate-100 bg-slate-50/80 text-xs font-bold text-slate-500 uppercase tracking-wider rounded-t-2xl">
                <div class="col-span-3">Prospek / Klien</div>
                <div class="col-span-2 text-right">Potensi Nilai</div>
                <div class="col-span-2 pl-4">Progress To-Do List</div>
                <div class="col-span-2">Tahap Terakhir</div>
                <div class="col-span-3 text-right">Kelola</div>
            </div>

            <!-- Table Body -->
            <div class="divide-y divide-slate-100">
                @foreach($leads as $lead)
                    @php
                        $completedTasks = $lead->tasks->where('status', 'done')->count();
                        $totalTasks = $lead->tasks->count();
                        $percentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
                    @endphp
                    <div class="flex flex-col sm:grid sm:grid-cols-12 gap-4 p-4 items-center hover:bg-slate-50/50 transition-colors group">
                        
                        <!-- Col 1: Prospek / Klien -->
                        <div class="col-span-3 w-full">
                            <a href="{{ route('admin.crm.leads.show', $lead) }}" class="text-sm font-bold text-slate-800 hover:text-primary-600 transition">{{ $lead->title }}</a>
                            <div class="flex items-center gap-1.5 mt-1">
                                @if($lead->contact)
                                    <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span class="text-xs font-semibold text-slate-500">{{ $lead->contact->first_name }} {{ $lead->contact->company ? '('.$lead->contact->company->name.')' : '' }}</span>
                                @else
                                    <span class="text-xs text-slate-400 italic">Tanpa Kontak</span>
                                @endif
                            </div>
                        </div>

                        <!-- Col 2: Nilai -->
                        <div class="col-span-2 w-full text-left sm:text-right">
                            <span class="text-xs text-slate-400 block sm:hidden mb-0.5">Potensi Nilai:</span>
                            <div class="text-sm font-extrabold text-emerald-600">
                                {{ $lead->value ? 'Rp ' . number_format($lead->value, 0, ',', '.') : '-' }}
                            </div>
                        </div>

                        <!-- Col 3: Progress -->
                        <div class="col-span-2 w-full sm:pl-4">
                            @if($lead->project_id && $lead->project)
                                @php
                                    $project = $lead->project;
                                    $milestones = $project->milestones;
                                    $totalM = $milestones->count();
                                    $completedM = $milestones->where('status', 'completed')->count();
                                    $pPercentage = $totalM > 0 ? round(($completedM / $totalM) * 100) : 0;
                                @endphp
                                <span class="text-xs text-slate-400 block sm:hidden mb-1">Progress Proyek:</span>
                                <div class="flex flex-col justify-center">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-xs font-bold text-indigo-700">{{ $pPercentage }}% Proyek Selesai</span>
                                        <span class="text-[10px] text-indigo-400 font-medium">{{ $completedM }}/{{ $totalM }} Milestone</span>
                                    </div>
                                    <div class="h-2 w-full bg-indigo-50 rounded-full overflow-hidden flex">
                                        <div class="h-full bg-indigo-500 rounded-full transition-all duration-1000 ease-out" style="width: {{ $pPercentage }}%"></div>
                                    </div>
                                </div>
                            @else
                                <span class="text-xs text-slate-400 block sm:hidden mb-1">Progress Pipeline:</span>
                                <div class="flex flex-col justify-center">
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-xs font-bold {{ $percentage == 100 ? 'text-emerald-600' : 'text-slate-700' }}">{{ $percentage }}% Selesai</span>
                                        <span class="text-[10px] text-slate-400 font-medium">{{ $completedTasks }} dari {{ $totalTasks }} Tugas</span>
                                    </div>
                                    <div class="h-2 w-full bg-slate-100 rounded-full overflow-hidden flex">
                                        <div class="h-full bg-emerald-500 rounded-full transition-all duration-1000 ease-out" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Col 4: Tahap Terakhir -->
                        <div class="col-span-2 w-full">
                            <span class="text-xs text-slate-400 block sm:hidden mb-0.5">Status:</span>
                            @if($lead->project_id)
                                <div class="inline-flex px-2.5 py-1 rounded text-[10px] font-bold uppercase tracking-wider bg-indigo-50 text-indigo-600 ring-1 ring-inset ring-indigo-500/10">
                                    PROJECT ON-GOING
                                </div>
                            @else
                                @php
                                    $activeTask = $lead->tasks->where('status', '!=', 'done')->sortBy('order_no')->first();
                                    $activeTaskTitle = $activeTask ? preg_replace('/^\d+\.\s*/', '', $activeTask->title) : 'COMPLETED';
                                    $bgColor = $activeTask ? 'bg-primary-50 text-primary-700 border border-primary-100' : 'bg-emerald-50 text-emerald-700 border border-emerald-100';
                                @endphp
                                <div class="inline-flex px-2.5 py-1 rounded text-[10px] font-bold uppercase tracking-wider {{ $bgColor }} max-w-[150px] truncate" title="{{ $activeTaskTitle }}">
                                    {{ $activeTaskTitle }}
                                </div>
                            @endif
                        </div>

                        <!-- Col 5: Kelola -->
                        <div class="col-span-3 w-full sm:text-right flex items-center justify-start sm:justify-end gap-2 mt-2 sm:mt-0">
                            @if($lead->project_id)
                                <a href="{{ route('admin.crm.leads.show', $lead) }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-lg hover:bg-indigo-100 border border-indigo-100 transition shadow-sm whitespace-nowrap">
                                    Lihat Proyek &rarr;
                                </a>
                            @else
                                <a href="{{ route('admin.crm.leads.show', $lead) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white text-[11px] font-black rounded-lg hover:bg-primary-700 transition shadow-md shadow-primary-200 uppercase tracking-wider whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                                    Kanban SOP
                                </a>
                            @endif
                            <div class="flex items-center gap-1.5 ml-2">
                                <a href="{{ route('admin.crm.leads.edit', $lead) }}" class="w-8 h-8 flex items-center justify-center text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition" title="Edit Data">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <form action="{{ route('admin.crm.leads.destroy', $lead) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus peluang ini?')" class="inline-block">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus Peluang">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

            @if($leads->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50 rounded-b-2xl">
                    {{ $leads->links('pagination::tailwind') }}
                </div>
            @endif
        </div>
    @endif
@endsection
