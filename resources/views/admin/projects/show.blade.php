@extends('admin.layouts.app')

@section('title', 'Detail Proyek')
@section('page-title', 'Detail Proyek: ' . $project->title)

@section('content')
<div class="space-y-6">
    <!-- Breadcrumb + Actions -->
    <div class="flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
        <a href="{{ route('admin.projects.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-slate-800 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke Daftar Proyek
        </a>
        <div class="flex gap-2 flex-wrap">
            @if($project->uuid)
                <a href="{{ route('client.portal', $project->uuid) }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 rounded-xl text-xs font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    Link Portal Klien
                </a>
            @endif
            <a href="{{ route('admin.projects.edit', $project) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-slate-100 text-slate-700 hover:bg-slate-200 rounded-xl text-xs font-bold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                Edit Proyek
            </a>
            <form action="{{ route('admin.projects.portfolio.publish', $project) }}" method="POST" onsubmit="return confirm('Publikasikan ke Portofolio website?')">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 rounded-xl text-xs font-bold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    Jadikan Portofolio
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- LEFT: Info + Finance + Team -->
        <div class="lg:col-span-1 space-y-5">
            <!-- Project Info Card -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 relative overflow-hidden">
                <div class="absolute top-4 right-4">
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase border {{ $project->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $project->is_active ? 'bg-emerald-500 animate-pulse' : 'bg-slate-400' }}"></span>
                        {{ $project->is_active ? 'Active' : 'Archived' }}
                    </span>
                </div>
                <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Informasi Proyek</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-[10px] text-slate-400 uppercase tracking-wider font-bold mb-1">Nama Klien</p>
                        <p class="font-bold text-slate-800">{{ $project->client_name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 uppercase tracking-wider font-bold mb-1">Kategori</p>
                        <p class="font-semibold text-slate-700">{{ $project->category ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-slate-400 uppercase tracking-wider font-bold mb-1">Deadline</p>
                        <p class="font-semibold {{ $project->deadline_date && $project->deadline_date < now() ? 'text-red-600' : 'text-slate-700' }}">
                            {{ $project->deadline_date ? $project->deadline_date->format('d MMMM Y') : 'Belum diatur' }}
                        </p>
                        @if($project->deadline_date)
                            <p class="text-xs text-slate-500 mt-0.5">{{ $project->deadline_date->diffForHumans() }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Financial Card -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
                <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Kalkulator Keuangan</h3>
                @php
                    $cost = $project->talents->sum('pivot.fee');
                    $revenue = $project->revenue ?? 0;
                    $profit = $revenue - $cost;
                    $margin = $revenue > 0 ? round(($profit / $revenue) * 100) : 0;
                @endphp
                <div class="space-y-3">
                    <div class="flex justify-between items-center bg-slate-50 p-3.5 rounded-xl border border-slate-100">
                        <div>
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Revenue</p>
                            <p class="text-lg font-black text-emerald-600">Rp {{ number_format($revenue, 0, ',', '.') }}</p>
                        </div>
                        <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <div class="flex justify-between items-center bg-red-50 p-3.5 rounded-xl border border-red-100">
                        <div>
                            <p class="text-[10px] text-red-400 font-bold uppercase tracking-wider">Total Biaya Vendor</p>
                            <p class="text-lg font-black text-red-600">- Rp {{ number_format($cost, 0, ',', '.') }}</p>
                        </div>
                        <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center border border-red-100">
                            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                    </div>
                    <div class="bg-gradient-to-br from-slate-800 to-slate-900 p-4 rounded-xl text-white">
                        <div class="flex justify-between items-center">
                            <p class="text-xs font-semibold text-slate-300">Estimasi Profit Kotor</p>
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $margin >= 30 ? 'bg-emerald-500/30 text-emerald-300' : 'bg-red-500/30 text-red-300' }}">
                                Margin {{ $margin }}%
                            </span>
                        </div>
                        <p class="text-2xl font-black mt-1">Rp {{ number_format($profit, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Team Card -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                    <h3 class="text-sm font-bold text-slate-800">Tim Talent</h3>
                    <button onclick="document.getElementById('assignModal').classList.remove('hidden')" class="inline-flex items-center gap-1.5 text-xs bg-primary-600 hover:bg-primary-700 text-white px-3 py-1.5 rounded-lg transition font-bold">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        + Assign
                    </button>
                </div>
                <div class="p-4 space-y-3">
                    @forelse($project->talents as $talent)
                        <div class="p-3 border border-slate-100 rounded-xl bg-slate-50/50 hover:border-primary-200 transition relative group">
                            <form action="{{ route('admin.projects.talents.destroy', [$project, $talent->pivot->id]) }}" method="POST" class="absolute top-2 right-2 lg:opacity-0 group-hover:opacity-100 transition" onsubmit="return confirm('Hapus talent dari proyek ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 w-6 h-6 flex items-center justify-center bg-white rounded-lg border border-red-100">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </form>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-primary-500 to-blue-600 flex items-center justify-center text-white font-bold text-xs shrink-0">
                                    {{ strtoupper(substr($talent->name, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 text-sm">{{ $talent->name }}</p>
                                    <p class="text-[10px] font-bold text-primary-600 uppercase tracking-wider">{{ $talent->role }}</p>
                                </div>
                            </div>
                            @if($talent->pivot->deliverables)
                                <p class="text-xs text-slate-500 leading-relaxed line-clamp-2 mb-2">{{ $talent->pivot->deliverables }}</p>
                            @endif
                            <div class="flex justify-between items-center pt-2 border-t border-slate-100">
                                <div class="flex gap-2">
                                    @if($talent->pivot->start_date)
                                        <span class="text-[10px] bg-slate-100 text-slate-600 px-2 py-0.5 rounded font-medium">{{ \Carbon\Carbon::parse($talent->pivot->start_date)->format('d M y') }}</span>
                                    @endif
                                    @if($talent->pivot->end_date)
                                        <span class="text-[10px] bg-amber-50 text-amber-700 px-2 py-0.5 rounded font-medium border border-amber-100">s/d {{ \Carbon\Carbon::parse($talent->pivot->end_date)->format('d M y') }}</span>
                                    @endif
                                </div>
                                <span class="text-xs font-black text-slate-700">Rp {{ number_format($talent->pivot->fee, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6">
                            <p class="text-xs text-slate-500">Belum ada tim yang ditugaskan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- RIGHT: Drag-and-Drop Kanban -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 h-full flex flex-col">
                <div class="flex justify-between items-center mb-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">Kanban Board & Milestones</h3>
                        <p class="text-xs text-slate-500">Drag kartu untuk memindahkan status. Klien dapat melihat progres ini.</p>
                    </div>
                </div>

                <!-- Add Milestone -->
                <form action="{{ route('admin.projects.milestones.store', $project) }}" method="POST" class="mb-5 flex gap-3">
                    @csrf
                    <input type="text" name="title" required placeholder="Tambah tugas baru (misal: Slicing Homepage, Setup Database)..."
                        class="flex-1 px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition">
                    <button type="submit" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-white text-sm font-bold rounded-xl transition shrink-0">+ Tambah</button>
                </form>

                <!-- Kanban Board with Drag-and-Drop -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 flex-1">
                    @php
                        $kanbanCols = [
                            'todo'        => ['label' => 'To Do',       'color' => 'text-slate-600',  'bg' => 'bg-slate-50',    'border' => 'border-slate-200', 'dot' => 'bg-slate-400'],
                            'in_progress' => ['label' => 'In Progress', 'color' => 'text-blue-600',   'bg' => 'bg-blue-50',     'border' => 'border-blue-200',  'dot' => 'bg-blue-500'],
                            'review'      => ['label' => 'Review',      'color' => 'text-amber-600',  'bg' => 'bg-amber-50',    'border' => 'border-amber-200', 'dot' => 'bg-amber-500'],
                            'done'        => ['label' => 'Done',        'color' => 'text-emerald-600','bg' => 'bg-emerald-50',  'border' => 'border-emerald-200','dot' => 'bg-emerald-500'],
                        ];
                    @endphp

                    @foreach($kanbanCols as $statusKey => $col)
                        <div class="flex flex-col">
                            <div class="flex items-center gap-2 mb-2.5 px-1">
                                <span class="w-2 h-2 rounded-full {{ $col['dot'] }}"></span>
                                <h4 class="text-xs font-bold {{ $col['color'] }} uppercase tracking-wide">{{ $col['label'] }}</h4>
                                <span class="ml-auto text-[10px] font-bold text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded-full">
                                    {{ $project->milestones->where('status', $statusKey)->count() }}
                                </span>
                            </div>
                            <div
                                class="kanban-col flex-1 min-h-[120px] rounded-xl {{ $col['bg'] }} border {{ $col['border'] }} p-2 flex flex-col gap-2"
                                data-status="{{ $statusKey }}">
                                @foreach($project->milestones->where('status', $statusKey) as $milestone)
                                    <div
                                        class="kanban-card bg-white border border-slate-200 shadow-sm rounded-xl p-3 cursor-grab active:cursor-grabbing hover:shadow-md hover:border-primary-200 transition-all select-none"
                                        data-id="{{ $milestone->id }}">
                                        <p class="text-sm font-semibold text-slate-800 leading-snug mb-2">{{ $milestone->title }}</p>
                                        <div class="flex items-center justify-between">
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full {{ $col['bg'] }} {{ $col['color'] }} border {{ $col['border'] }}">{{ $col['label'] }}</span>
                                            <form action="{{ route('admin.projects.milestones.destroy', $milestone) }}" method="POST" onsubmit="return confirm('Hapus tugas?')" class="lg:opacity-0 group-hover:opacity-100">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="w-5 h-5 flex items-center justify-center text-slate-300 hover:text-red-500 transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Assign Talent Modal -->
<div id="assignModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-slate-800">Assign Freelancer ke Proyek</h3>
            <button onclick="document.getElementById('assignModal').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-200 text-slate-500 hover:bg-slate-300 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form action="{{ route('admin.projects.talents.store', $project) }}" method="POST" id="assignForm" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Pilih Freelancer *</label>
                <select name="talent_id" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition">
                    <option value="">-- Pilih dari Talent Pool --</option>
                    @foreach($availableTalents as $t)
                        <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->role }}) — Rp {{ number_format($t->rate, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Deskripsi Tugas / Deliverables *</label>
                <textarea name="deliverables" required rows="3" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition" placeholder="Slicing 5 halaman sesuai Figma, setup API, dll..."></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Tanggal Mulai</label>
                    <input type="date" name="start_date" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Tanggal Selesai</label>
                    <input type="date" name="end_date" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 transition">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Nominal Fee / Upah *</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-sm text-slate-400 font-semibold">Rp</span>
                    <input type="text" name="fee" required class="rupiah-input w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition" placeholder="5.000.000">
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-2 border-t border-slate-100 mt-2">
                <button type="button" onclick="document.getElementById('assignModal').classList.add('hidden')" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition">Batal</button>
                <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-primary-600 rounded-xl hover:bg-primary-700 transition shadow-sm">Assign Talent</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.3/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const cols = document.querySelectorAll('.kanban-col');
    const CSRF = '{{ csrf_token() }}';

    cols.forEach(col => {
        new Sortable(col, {
            group: 'kanban-milestones',
            animation: 150,
            ghostClass: 'opacity-40',
            dragClass: 'rotate-1 shadow-xl cursor-grabbing',
            chosenClass: 'ring-2 ring-primary-400',
            onEnd: function(evt) {
                const id = evt.item.dataset.id;
                const newStatus = evt.to.dataset.status;

                // Visual update: update badge text and colors
                const badge = evt.item.querySelector('span');
                const colDefs = {
                    'todo':        { label: 'To Do',       cls: 'text-slate-600 bg-slate-50 border-slate-200' },
                    'in_progress': { label: 'In Progress', cls: 'text-blue-600 bg-blue-50 border-blue-200' },
                    'review':      { label: 'Review',      cls: 'text-amber-600 bg-amber-50 border-amber-200' },
                    'done':        { label: 'Done',        cls: 'text-emerald-600 bg-emerald-50 border-emerald-200' },
                };
                if (badge && colDefs[newStatus]) {
                    badge.className = `text-[10px] font-bold px-2 py-0.5 rounded-full border ${colDefs[newStatus].cls}`;
                    badge.textContent = colDefs[newStatus].label;
                }

                // Update column counts
                cols.forEach(c => {
                    const count = c.querySelectorAll('.kanban-card').length;
                    const countBadge = c.previousElementSibling?.querySelector('span:last-child');
                    if (countBadge) countBadge.textContent = count;
                });

                // Persist async
                fetch(`/admin/milestones/${id}`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ status: newStatus })
                }).catch(() => {
                    // Show a subtle error indicator if needed
                    evt.item.classList.add('border-red-300');
                    setTimeout(() => evt.item.classList.remove('border-red-300'), 2000);
                });
            }
        });
    });
});
</script>
@endpush

@endsection
