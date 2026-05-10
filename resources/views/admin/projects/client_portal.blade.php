<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Proyek: {{ $project->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen py-10 px-4">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 sm:p-12 mb-8 text-center relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600"></div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 mb-4">{{ $project->title }}</h1>
            <p class="text-slate-500 max-w-xl mx-auto mb-8">{{ $project->description }}</p>
            
            <div class="inline-flex flex-wrap justify-center gap-4 text-sm font-medium bg-slate-50 py-3 px-6 rounded-2xl border border-slate-200">
                <div class="flex items-center gap-2"><span class="text-slate-400">Klien:</span> <span class="text-slate-800">{{ $project->client_name ?? 'Confidential' }}</span></div>
                <div class="w-px h-4 bg-slate-300 hidden sm:block"></div>
                <div class="flex items-center gap-2"><span class="text-slate-400">Target Selesai:</span> <span class="text-slate-800">{{ $project->deadline_date ? $project->deadline_date->format('d M Y') : 'TBD' }}</span></div>
            </div>
        </div>

        <!-- Overal Progress -->
        @php
            $total = $project->milestones->count();
            $done = $project->milestones->where('status', 'done')->count();
            $percentage = $total > 0 ? round(($done / $total) * 100) : 0;
        @endphp
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8 mb-8">
            <div class="flex justify-between items-end mb-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Progres Keseluruhan</h2>
                    <p class="text-sm text-slate-500">Berdasarkan penyelesaian *milestone* proyek.</p>
                </div>
                <div class="text-3xl font-extrabold text-indigo-600">{{ $percentage }}%</div>
            </div>
            <div class="w-full bg-slate-100 rounded-full h-4 overflow-hidden">
                <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-4 rounded-full transition-all duration-1000 ease-in-out" style="width: {{ $percentage }}%"></div>
            </div>
        </div>

        <!-- Milestones Tracker -->
        <h2 class="text-2xl font-bold text-slate-900 mb-6 pl-2">Detail Pengerjaan (Milestones)</h2>
        <div class="space-y-4">
            @forelse($project->milestones as $milestone)
                <div class="bg-white p-6 rounded-2xl shadow-sm border {{ $milestone->status == 'done' ? 'border-emerald-200' : 'border-slate-100' }} flex flex-col sm:flex-row gap-4 items-start sm:items-center transition-all hover:shadow-md">
                    <!-- Status Icon -->
                    <div class="shrink-0 flex items-center justify-center w-12 h-12 rounded-full 
                        {{ $milestone->status == 'todo' ? 'bg-slate-100 text-slate-400' : '' }}
                        {{ $milestone->status == 'in_progress' ? 'bg-blue-100 text-blue-600 animate-pulse' : '' }}
                        {{ $milestone->status == 'review' ? 'bg-amber-100 text-amber-600' : '' }}
                        {{ $milestone->status == 'done' ? 'bg-emerald-100 text-emerald-600' : '' }}">
                        @if($milestone->status == 'done')
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        @elseif($milestone->status == 'in_progress')
                            <svg class="w-6 h-6 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        @elseif($milestone->status == 'review')
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        @else
                            <div class="w-3 h-3 bg-slate-300 rounded-full"></div>
                        @endif
                    </div>
                    
                    <div class="flex-1">
                        <h3 class="text-base font-bold text-slate-800 mb-1 {{ $milestone->status == 'done' ? 'line-through text-slate-400' : '' }}">{{ $milestone->title }}</h3>
                        <p class="text-xs text-slate-500">Diperbarui: {{ $milestone->updated_at->diffForHumans() }}</p>
                    </div>

                    <div>
                        <span class="inline-flex px-3 py-1.5 rounded-xl text-xs font-bold uppercase tracking-widest
                            {{ $milestone->status == 'todo' ? 'bg-slate-100 text-slate-600' : '' }}
                            {{ $milestone->status == 'in_progress' ? 'bg-blue-50 text-blue-600' : '' }}
                            {{ $milestone->status == 'review' ? 'bg-amber-50 text-amber-600' : '' }}
                            {{ $milestone->status == 'done' ? 'bg-emerald-50 text-emerald-600' : '' }}">
                            {{ str_replace('_', ' ', $milestone->status) }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="text-center py-12 text-slate-500 bg-white rounded-3xl border border-slate-100">
                    Sistem belum mempublikasikan rekam jejak untuk proyek ini.
                </div>
            @endforelse
        </div>
        
        <div class="mt-12 text-center">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Powered by Sienative Digital</p>
        </div>
    </div>
</body>
</html>
