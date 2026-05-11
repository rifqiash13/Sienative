@extends('admin.layouts.app')

@section('title', 'Detail Peluang')
@section('page-title', 'Detail Peluang: ' . $lead->title)

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
        <a href="{{ route('admin.crm.leads.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-800 transition flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar
        </a>
        <div class="flex gap-2">
            <a href="{{ route('admin.crm.leads.edit', $lead) }}" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-medium transition">
                Edit Lead
            </a>
            <a href="{{ route('admin.crm.leads.proposal', $lead) }}" target="_blank" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-sm font-medium hover:bg-indigo-500 transition shadow-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Buat Proposal / Quotation
            </a>
        </div>
    </div>

    <!-- Alert Success Auto-convert -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Live Project Tracker (If Deal Closed) -->
    @if($lead->project_id && $lead->project)
        <div class="bg-gradient-to-br from-indigo-50 to-blue-50 rounded-2xl border border-indigo-100 shadow-sm p-6 sm:p-8 mb-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-indigo-400 rounded-full blur-3xl opacity-10"></div>
            
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 relative z-10">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-indigo-600 text-white text-[10px] font-black uppercase tracking-widest rounded-full mb-3 shadow-md shadow-indigo-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                        Project On-Going
                    </span>
                    <h3 class="text-xl font-bold text-indigo-950">Pelaksanaan Proyek Aktif</h3>
                    <p class="text-sm text-indigo-700/80 mt-1">Peluang ini telah sukses menjadi Proyek. Pantau progres lapangannya di bawah ini.</p>
                </div>
                <a href="{{ route('admin.projects.show', $lead->project_id) }}" class="shrink-0 px-5 py-2.5 bg-white text-indigo-600 font-bold text-sm rounded-xl border border-indigo-200 shadow-sm hover:bg-indigo-600 hover:text-white hover:border-indigo-600 transition-all duration-300 flex items-center gap-2">
                    Buka Board Kanban Proyek
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
            
            @php
                $project = $lead->project;
                $milestones = $project->milestones;
                $totalM = $milestones->count();
                $completedM = $milestones->where('status', 'completed')->count();
                $pPercentage = $totalM > 0 ? round(($completedM / $totalM) * 100) : 0;
            @endphp
            
            <div class="mt-6 bg-white/70 backdrop-blur-sm p-5 rounded-xl border border-white shadow-sm relative z-10">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-bold text-indigo-900">Progress Kanban Proyek</span>
                    <span class="text-xs font-bold text-indigo-600">{{ $pPercentage }}% Selesai ({{ $completedM }}/{{ $totalM }})</span>
                </div>
                <div class="w-full h-2.5 bg-indigo-100 rounded-full overflow-hidden">
                    <div class="h-full bg-indigo-500 rounded-full transition-all duration-1000" style="width: {{ $pPercentage }}%"></div>
                </div>
                
                @if($totalM > 0)
                    <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        @foreach($milestones->take(4) as $m)
                            <div class="flex items-start gap-2 p-2.5 rounded-lg {{ $m->status == 'completed' ? 'bg-emerald-50 border border-emerald-100' : 'bg-white border border-indigo-50/50' }} transition">
                                <div class="mt-0.5 shrink-0">
                                    @if($m->status == 'completed')
                                        <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    @else
                                        <div class="w-4 h-4 rounded-full border-2 border-slate-300"></div>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold {{ $m->status == 'completed' ? 'text-emerald-800' : 'text-slate-700' }} line-clamp-1" title="{{ $m->title }}">{{ $m->title }}</p>
                                    <p class="text-[9px] text-slate-400 mt-0.5">{{ $m->due_date ? \Carbon\Carbon::parse($m->due_date)->format('d M') : 'No Date' }}</p>
                                </div>
                            </div>
                        @endforeach
                        @if($totalM > 4)
                            <div class="flex items-center justify-center p-2.5 rounded-lg bg-indigo-50/50 border border-indigo-100 border-dashed text-xs font-semibold text-indigo-500">
                                +{{ $totalM - 4 }} milestone lainnya
                            </div>
                        @endif
                    </div>
                @else
                     <p class="text-xs text-indigo-500 mt-3 font-medium bg-indigo-50 inline-block px-3 py-1.5 rounded-lg">ℹ️ Belum ada milestone (To-Do List Kanban) yang dibuat di proyek ini.</p>
                @endif
            </div>
        </div>
    @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Lead Information -->
        
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Informasi Peluang</h3>
                
                <div class="space-y-4">
                    <div>
                        <p class="text-xs text-slate-500 mb-1">Status saat ini</p>
                        @if($lead->project_id)
                            <span class="inline-flex px-2 py-1 rounded text-xs font-semibold uppercase bg-indigo-50 text-indigo-600 ring-1 ring-inset ring-indigo-500/10">
                                PROJECT ON-GOING
                            </span>
                        @else
                            @php
                                $activeTask = $lead->tasks->where('status', '!=', 'done')->sortBy('order_no')->first();
                                $activeTaskTitle = $activeTask ? preg_replace('/^\d+\.\s*/', '', $activeTask->title) : 'COMPLETED';
                                $bgColor = $activeTask ? 'bg-primary-50 text-primary-700 ring-primary-500/10' : 'bg-emerald-50 text-emerald-700 ring-emerald-500/10';
                            @endphp
                            <span class="inline-flex px-2.5 py-1 rounded text-[10px] font-bold uppercase tracking-wider {{ $bgColor }} ring-1 ring-inset truncate max-w-full" title="{{ $activeTaskTitle }}">
                                {{ $activeTaskTitle }}
                            </span>
                        @endif
                    </div>

                    <div>
                        <p class="text-xs text-slate-500 mb-1">Estimasi Nilai Proyek</p>
                        <p class="font-bold text-emerald-600 text-lg">Rp {{ number_format($lead->value, 0, ',', '.') }}</p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500 mb-1">Tenggat Waktu / Close Date</p>
                        <p class="font-medium text-slate-800">{{ $lead->expected_close_date ? $lead->expected_close_date->format('d F Y') : '-' }}</p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-500 mb-1">Deskripsi Tambahan</p>
                        <p class="text-sm text-slate-700">{{ $lead->description ?? 'Tidak ada deskripsi.' }}</p>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                <h3 class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Informasi Kontak & Klien</h3>
                
                @if($lead->contact)
                    <div class="space-y-3">
                        <div>
                            <p class="font-bold text-slate-800">{{ $lead->contact->first_name }} {{ $lead->contact->last_name }}</p>
                            <p class="text-sm text-slate-500">{{ $lead->contact->job_title ?? 'PIC' }}</p>
                        </div>
                        
                        @if($lead->contact->company)
                            <div class="pt-3 border-t border-slate-100">
                                <p class="text-xs text-slate-500 mb-1">Perusahaan</p>
                                <p class="font-medium text-slate-800">{{ $lead->contact->company->name }}</p>
                            </div>
                        @endif

                        <div class="pt-3 border-t border-slate-100 flex flex-col gap-1">
                            @if($lead->contact->email)
                                <a href="mailto:{{ $lead->contact->email }}" class="text-sm text-primary-600 hover:underline flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    {{ $lead->contact->email }}
                                </a>
                            @endif
                            @if($lead->contact->phone)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $lead->contact->phone) }}" target="_blank" class="text-sm text-emerald-600 hover:underline flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    {{ $lead->contact->phone }}
                                </a>
                            @endif
                        </div>
                    </div>
                @else
                    <p class="text-sm text-slate-500 italic">Tidak ada kontak yang terhubung dengan peluang ini.</p>
                @endif
            </div>
    </div>

    <!-- CRM Pipeline Kanban Board -->
    @if($lead->tasks && count($lead->tasks) > 0)
        <div class="bg-slate-50/50 rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 mb-6 relative">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-8 gap-4">
                <div>
                    <h3 class="text-2xl font-black text-slate-800 tracking-tight">Papan Kanban SOP (Pra-Penjualan)</h3>
                    <p class="text-sm text-slate-500 mt-1.5 font-medium">Geser kartu tiket ke kolom yang sesuai. Klik kartu untuk menempelkan <b class="text-slate-700">Catatan, Link Meeting & Dokumen Referensi</b>.</p>
                </div>
                @php
                    $completedTasks = $lead->tasks->where('status', 'done')->count();
                    $totalTasks = $lead->tasks->count();
                    $percentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
                @endphp
                <div class="bg-white px-5 py-3 rounded-2xl border border-slate-100 shadow-sm text-right shrink-0">
                    <span class="text-3xl font-black {{ $percentage == 100 ? 'text-emerald-500' : 'text-primary-600' }} leading-none">{{ $percentage }}%</span>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">SOP Selesai</p>
                </div>
            </div>

            <!-- Kanban Columns -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach(['todo' => 'To Do / Harus Dikerjakan', 'in_progress' => 'In Progress / Sedang Jalan', 'done' => 'Selesai'] as $colStatus => $colTitle)
                    <div class="bg-slate-100/60 rounded-2xl p-4 flex flex-col border border-slate-200/50">
                        <div class="flex items-center justify-between mb-4 px-2">
                            <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full {{ $colStatus == 'todo' ? 'bg-slate-400' : ($colStatus == 'in_progress' ? 'bg-primary-500 shadow-lg shadow-primary-500/40' : 'bg-emerald-500 shadow-lg shadow-emerald-500/40') }}"></span>
                                {{ $colTitle }}
                            </h4>
                            <span class="bg-white text-slate-600 px-2 py-0.5 rounded-full text-xs font-bold border border-slate-200 shadow-sm" id="count-{{ $colStatus }}">
                                {{ $lead->tasks->where('status', $colStatus)->count() }}
                            </span>
                        </div>
                        
                        <!-- Drag Area -->
                        <div class="flex-1 space-y-3 kanban-list min-h-[150px] pb-4" data-status="{{ $colStatus }}">
                            @foreach($lead->tasks->where('status', $colStatus)->sortBy('order_no') as $task)
                                <div class="kanban-card bg-white p-4.5 rounded-xl border border-slate-200 shadow-sm hover:border-primary-300 hover:shadow-md transition-all cursor-grab relative group" data-id="{{ $task->id }}" onclick="openTaskModal({{ $task->toJson() }})">
                                    <p class="text-sm font-bold pr-6 {{ $colStatus == 'done' ? 'text-emerald-800 line-through decoration-emerald-300 decoration-2 opacity-80' : 'text-slate-800' }}">{{ $task->title }}</p>
                                    
                                    <div class="absolute top-4 right-4 text-slate-300 group-hover:text-primary-400 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </div>

                                    <!-- Meta Indicators -->
                                    <div class="flex items-center gap-4 mt-4">
                                        @if($task->notes)
                                            <div class="flex items-center gap-1.5 text-xs font-semibold text-amber-600 bg-amber-50 px-2 py-1 rounded-md">
                                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/></svg>
                                                Catatan
                                            </div>
                                        @endif
                                        @if($task->meeting_link)
                                            <div class="flex items-center gap-1.5 text-xs font-semibold text-blue-600 bg-blue-50 px-2 py-1 rounded-md">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                                Meet info
                                            </div>
                                        @endif
                                        @if($task->document_path)
                                            <div class="flex items-center gap-1.5 text-xs font-semibold text-rose-600 bg-rose-50 px-2 py-1 rounded-md">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                                Doc
                                            </div>
                                        @endif
                                        @if(!$task->notes && !$task->meeting_link && !$task->document_path)
                                            <span class="text-[10px] text-slate-300 italic font-medium">Belum ada meta data...</span>
                                        @endif
                                    </div>
                                    @if(str_contains(strtolower($task->title), 'deal') && $colStatus == 'todo')
                                        <div class="mt-3 inline-flex px-2 py-0.5 rounded text-[9px] font-bold text-amber-600 bg-amber-50 border border-amber-100 uppercase tracking-widest">
                                            Kanban Deal Otomatis Membuat Proyek
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Task Edit Modal -->
        <div id="taskModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 bg-slate-900/60 backdrop-blur-sm transition-opacity opacity-0" aria-hidden="true">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden flex flex-col max-h-[90vh] scale-95 transition-transform" id="taskModalContent">
                <form id="taskForm" action="" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-widest text-primary-600 bg-primary-50 px-2 py-1 rounded-md mb-1 inline-block">Detail Tiket SOP</span>
                            <h3 class="text-xl font-bold text-slate-800" id="modalTaskTitle">Task Title</h3>
                        </div>
                        <button type="button" onclick="closeTaskModal()" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-200 text-slate-500 hover:bg-slate-300 hover:text-slate-700 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    
                    <div class="p-6 overflow-y-auto space-y-6">
                        <!-- Panduan SOP Dinamis -->
                        <div id="sopGuidelineArea" class="hidden bg-indigo-50/40 border border-indigo-100 rounded-2xl p-4.5">
                            <h4 class="text-[11px] font-black uppercase tracking-widest text-indigo-500 mb-2.5 flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                                Panduan SOP Langkah Ini
                            </h4>
                            <div id="sopGuidelineContent" class="text-sm text-slate-700 space-y-2.5 leading-relaxed">
                                <!-- JS Injected Content -->
                            </div>
                        </div>

                        <!-- Notes -->
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Catatan / Detail Aktivitas</label>
                            <textarea id="modalTaskNotes" name="notes" rows="4" class="w-full rounded-xl border-slate-200 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm placeholder:text-slate-400" placeholder="Masukkan ringkasan perbincangan, hasil meet, atau instruksi..."></textarea>
                        </div>
                        
                        <!-- Meeting Link -->
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Tautan Meeting / Lokasi <span class="text-slate-400 font-normal">(Opsional)</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                </div>
                                <input type="text" id="modalTaskMeeting" name="meeting_link" class="w-full pl-10 rounded-xl border-slate-200 shadow-sm focus:border-primary-500 focus:ring-primary-500 text-sm" placeholder="Contoh: https://zoom.us/j/1234 atau 'Kantor Klien LT.4'">
                            </div>
                        </div>

                        <!-- Document -->
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">Lampirkan Dokumen Referensi <span class="text-slate-400 font-normal">(Opsional)</span></label>
                            
                            <div id="existingDocArea" class="hidden mb-3 p-3 bg-emerald-50 border border-emerald-100 rounded-lg flex items-center justify-between">
                                <div class="flex items-center gap-2 text-emerald-700 text-sm font-semibold">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Dokumen saat ini terlampir
                                </div>
                                <a href="#" id="modalDocLink" target="_blank" class="px-3 py-1 bg-white text-emerald-600 rounded-md text-xs font-bold border border-emerald-200 hover:bg-emerald-600 hover:text-white transition">Lihat File</a>
                            </div>

                            <input type="file" id="modalTaskDoc" name="document" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 transition-all border border-slate-200 rounded-xl cursor-pointer">
                            <p class="mt-2 text-xs text-slate-400">Format: PDF, DOCX, JPG, PNG (Max: 10MB). Unggahan baru akan menimpa file lama.</p>
                        </div>
                    </div>

                    <div class="px-3 sm:px-6 py-4 border-t border-slate-100 bg-slate-50 flex justify-end gap-3">
                        <button type="button" onclick="closeTaskModal()" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition">Batalkan</button>
                        <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-primary-600 rounded-xl hover:bg-primary-700 transition shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        const sopGuidelines = {
            '1. Prospecting': `
                <p><strong class="text-slate-800">🎯 Tujuan:</strong> Mencari perusahaan yang kemungkinan butuh jasa Anda.</p>
                <p><strong class="text-slate-800">💡 Aktivitas/Sumber:</strong> Relasi pribadi, referral, LinkedIn, WA/email outreach, datang langsung, komunitas, marketplace, iklan.</p>
                <p><strong class="text-slate-800">📄 Dokumen Dibutuhkan:</strong> Company profile, portfolio, service list, rate card, template perkenalan, deck presentasi.</p>
            `,
            '2. Initial Approach': `
                <p><strong class="text-slate-800">🎯 Tujuan:</strong> Membuka percakapan dan mencari ketertarikan (apakah ada kebutuhan, siapa decision maker, masalah urgent).</p>
                <p><strong class="text-slate-800">💡 Aktivitas:</strong> Kirim pesan perkenalan, telepon singkat, meeting perkenalan, follow-up dari referral.</p>
                <p><strong class="text-slate-800">📄 Dokumen Dibutuhkan:</strong> Script outreach, company profile, portfolio deck, one-pager penawaran, list pertanyaan discovery.</p>
            `,
            '3. Qualification': `
                <p><strong class="text-slate-800">🎯 Tujuan:</strong> Menilai apakah prospek layak dikejar agar tidak membuang waktu secara cuma-cuma.</p>
                <p><strong class="text-slate-800">💡 Yang Dinilai:</strong> Kebutuhan nyata, kemampuan bayar (budget), kejelasan decision maker, scope masuk akal, timeline realistis.</p>
                <p><strong class="text-slate-800">📄 Dokumen Dibutuhkan:</strong> Lead qualification sheet, CRM tracking, meeting notes.</p>
            `,
            '4. Discovery Meeting': `
                <p><strong class="text-slate-800">🎯 Tujuan:</strong> Memahami kebutuhan bisnis secara mendalam (pain points, target sistem, user role, alur kerja).</p>
                <p><strong class="text-slate-800">💡 Topik Fokus:</strong> Proses bisnis saat ini, prioritas fitur utama, deadline yang diyakini, budget ekspektasi klien.</p>
                <p><strong class="text-slate-800">📄 Dokumen Dibutuhkan:</strong> Discovery questionnaire, MoM (Minutes of Meeting), requirement notes, daftar fitur dasar.</p>
            `,
            '5. Solution Mapping': `
                <p><strong class="text-slate-800">🎯 Tujuan:</strong> Menerjemahkan masalah klien menjadi solusi teknis dan arsitektur produk.</p>
                <p><strong class="text-slate-800">💡 Output Ideasi:</strong> Menentukan jenis solusi, modul utama pembentuk, prioritas rilis, dan pendekatan pengembangan sistem.</p>
                <p><strong class="text-slate-800">📄 Dokumen Dibutuhkan:</strong> Requirement summary, scope draft, flowchart/user flow, wireframe kasar, arsitektur dasar.</p>
            `,
            '6. Estimasi Biaya & Timeline': `
                <p><strong class="text-slate-800">🎯 Tujuan:</strong> Mengubah rancangan scope solusi menjadi angka estimasi nilai (biaya) dan jadwal rilis (timeline).</p>
                <p><strong class="text-slate-800">💡 Variabel Penentu:</strong> Kompleksitas modul, ketersediaan library, integrasi backend/pihak ketiga, resiko bugs, testing, maintenance.</p>
                <p><strong class="text-slate-800">📄 Dokumen Dibutuhkan:</strong> Lembar harga (Breakdown quotation), timeline project, milestone plan, asumsi & batasan teknis.</p>
            `,
            '7. Proposal': `
                <p><strong class="text-slate-800">🎯 Tujuan:</strong> Menyajikan dokumen penawaran resmi dan berkelas yang dapat di-review oleh pihak klien.</p>
                <p><strong class="text-slate-800">💡 Isi Dokumen:</strong> Latar belakang pengerjaan, ruang lingkup, deliverables (hasil akhir), jadwal, harga paket, terms of payment.</p>
                <p><strong class="text-slate-800">📄 Dokumen Dibutuhkan:</strong> Proposal Project Resmi, Lampiran harga resmi (Quotation), Dokumen Scope of Work (SOW).</p>
            `,
            '8. Presentasi Proposal': `
                <p><strong class="text-slate-800">🎯 Tujuan:</strong> Menyampaikan presentasi langsung untuk menutup celah gap pemahaman dan menengahi negosiasi alot dengan klien.</p>
                <p><strong class="text-slate-800">💡 Poin Negosiasi:</strong> Harga akhir, scope yang bisa di-cut (dikupas), batas maksimal revisi, kepemilikan source code, support tahunan.</p>
                <p><strong class="text-slate-800">📄 Dokumen Dibutuhkan:</strong> Revisi quotation, comparison package (opsi harga A vs B), meeting notes hasil negosiasi.</p>
            `,
            '9. Closing': `
                <p><strong class="text-slate-800">🎯 Tujuan:</strong> Mengikat kesepakatan secara sah (legalitas operasional) dan mentransisi Peluang Penjualan menjadi Proyek Riil Eksekusi.</p>
                <p><strong class="text-slate-800">💡 Poin Kontrak:</strong> Identitas para pihak, finalisasi deliverables, persentase nilai terminologi pembayaran (DP dll), SLA garansi pengerjaan.</p>
                <p><strong class="text-slate-800">📄 Dokumen Dibutuhkan:</strong> Lembar SPK / Project Agreement final, NDA (Non-Disclosure Agreement), Faktur/Invoice DP awal.</p>
            `
        };

        document.addEventListener('DOMContentLoaded', function() {
            const kanbanLists = document.querySelectorAll('.kanban-list');
            
            kanbanLists.forEach(list => {
                new Sortable(list, {
                    group: 'kanban',
                    animation: 150,
                    ghostClass: 'opacity-40',
                    onEnd: function(evt) {
                        const itemEl = evt.item;
                        const taskId = itemEl.dataset.id;
                        const newStatus = evt.to.dataset.status;
                        
                        updateColumnCounts();
                        
                        fetch(`/admin/crm/tasks/${taskId}/status`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ status: newStatus })
                        }).then(res => res.json()).then(data => {
                            if(!data.success) {
                                alert('Gagal menyimpan perubahan status.');
                            } else if(data.is_deal) {
                                window.location.reload();
                            }
                        }).catch(err => {
                            console.error(err);
                            alert('Terjadi kesalahan jaringan.');
                        });
                    }
                });
            });
            
            function updateColumnCounts() {
                ['todo', 'in_progress', 'done'].forEach(status => {
                    const el = document.querySelector(`.kanban-list[data-status="${status}"]`);
                    if(el) {
                        document.getElementById(`count-${status}`).innerText = el.children.length;
                    }
                });
            }
        });

        function openTaskModal(task) {
            const modal = document.getElementById('taskModal');
            const content = document.getElementById('taskModalContent');
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                content.classList.remove('scale-95');
            }, 10);
            
            document.getElementById('modalTaskTitle').innerText = task.title;
            document.getElementById('modalTaskNotes').value = task.notes || '';
            document.getElementById('modalTaskMeeting').value = task.meeting_link || '';
            
            document.getElementById('taskForm').action = `/admin/crm/tasks/${task.id}/details`;
            
            const docArea = document.getElementById('existingDocArea');
            if(task.document_path) {
                docArea.classList.remove('hidden');
                docArea.classList.add('flex');
                document.getElementById('modalDocLink').href = `/storage/${task.document_path}`;
            } else {
                docArea.classList.add('hidden');
                docArea.classList.remove('flex');
            }

            // Panduan SOP Dinamis
            const sopGuidelineArea = document.getElementById('sopGuidelineArea');
            const sopGuidelineContent = document.getElementById('sopGuidelineContent');
            
            let matchingSop = null;
            for (const key of Object.keys(sopGuidelines)) {
                if (task.title && task.title.toLowerCase().startsWith(key.toLowerCase())) {
                    matchingSop = key;
                    break;
                }
            }

            if (matchingSop) {
                sopGuidelineContent.innerHTML = sopGuidelines[matchingSop];
                sopGuidelineArea.classList.remove('hidden');
                sopGuidelineArea.classList.add('block');
            } else {
                sopGuidelineArea.classList.add('hidden');
                sopGuidelineArea.classList.remove('block');
            }
        }

        function closeTaskModal() {
            const modal = document.getElementById('taskModal');
            const content = document.getElementById('taskModalContent');
            
            modal.classList.add('opacity-0');
            content.classList.add('scale-95');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.getElementById('taskForm').reset();
            }, 200);
        }
    </script>
    @endpush
@endsection
