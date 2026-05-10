@extends('admin.layouts.app')

@section('title', 'Dashboard CRM')
@section('page-title', 'Dashboard CRM')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
        <p class="text-slate-500 text-sm">Beranda ringkasan performa penjualan dan pipeline Anda.</p>
        <div class="flex gap-2">
            <a href="{{ route('admin.crm.leads.create') }}" class="px-4 py-2 bg-primary-600 text-white rounded-xl text-sm font-medium hover:bg-primary-500 transition shadow-sm">
                + Tambah Peluang
            </a>
        </div>
    </div>

    <!-- Top Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Prospek Aktif</p>
                    <h3 class="text-2xl font-bold text-slate-800">{{ $totalLeads }}</h3>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Nilai Pipeline (Dalam Negosiasi)</p>
                    <h3 class="text-2xl font-bold text-slate-800">Rp {{ number_format($totalPipelineValue, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Penjualan Sukses</p>
                    <h3 class="text-2xl font-bold text-slate-800">Rp {{ number_format($wonValue, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Sales Funnel -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-6 border-b border-slate-100 pb-4">Sales Funnel</h3>
            
            <div class="space-y-4">
                @php 
                    $maxFunnel = max(array_values($funnel)); 
                    $maxFunnel = $maxFunnel > 0 ? $maxFunnel : 1;
                @endphp
                
                @foreach([
                    'prospect' => ['Mencari Kesesuaian', 'bg-blue-100', 'bg-blue-500'],
                    'qualification' => ['Kualifikasi', 'bg-indigo-100', 'bg-indigo-500'],
                    'proposal' => ['Kirim Proposal', 'bg-purple-100', 'bg-purple-500'],
                    'negotiation' => ['Negosiasi', 'bg-amber-100', 'bg-amber-500'],
                    'closed_won' => ['Deal Sukses', 'bg-emerald-100', 'bg-emerald-500'],
                ] as $key => $data)
                    @php $width = ($funnel[$key] / $maxFunnel) * 100; @endphp
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-medium text-slate-700">{{ $data[0] }}</span>
                            <span class="text-slate-500 font-bold">{{ $funnel[$key] }} Leads</span>
                        </div>
                        <div class="w-full {{ $data[1] }} rounded-full h-2.5">
                            <div class="{{ $data[2] }} h-2.5 rounded-full" style="width: {{ $width > 0 ? $width : 0 }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Reminders / Tasks -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-6 border-b border-slate-100 pb-4">Tugas & Pengingat Aktif</h3>
            
            @if($activeReminders->isEmpty())
                <div class="text-center py-8">
                    <p class="text-sm text-slate-500">Tidak ada pengingat atau tugas tertunda.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($activeReminders as $reminder)
                        <div class="flex items-start gap-4 p-4 rounded-xl border border-slate-100 {{ $reminder->reminder_date < now() ? 'bg-red-50/50 border-red-100' : 'bg-slate-50' }}">
                            <div class="shrink-0 pt-1">
                                <form action="{{ route('admin.crm.activities.complete', $reminder) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="w-6 h-6 rounded-full border-2 border-slate-300 flex items-center justify-center hover:border-emerald-500 hover:bg-emerald-50 text-transparent hover:text-emerald-500 transition group" title="Tandai Selesai">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                </form>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start mb-1">
                                    <h4 class="text-sm font-bold text-slate-800">
                                        {{ ucfirst($reminder->type) }} - <a href="{{ route('admin.crm.leads.show', $reminder->lead) }}" class="text-primary-600 hover:underline">{{ $reminder->lead->title }}</a>
                                    </h4>
                                    <span class="text-xs font-semibold px-2 py-1 rounded-md {{ $reminder->reminder_date < now() ? 'bg-red-100 text-red-700' : 'bg-blue-100 text-blue-700' }}">
                                        {{ $reminder->reminder_date->format('d M') }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-600 mb-2">{{ $reminder->description }}</p>
                                @if($reminder->lead->contact)
                                    <p class="text-[11px] text-slate-500 font-medium">PIC: {{ $reminder->lead->contact->first_name }} {{ $reminder->lead->contact->last_name }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
