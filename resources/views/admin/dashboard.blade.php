@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    {{-- Stats Cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                @if($stats['unread_messages'] > 0)
                    <span class="px-2 py-0.5 text-[10px] font-bold text-red-600 bg-red-50 border border-red-100 rounded-full">{{ $stats['unread_messages'] }} baru</span>
                @endif
            </div>
            <p class="text-2xl font-bold text-slate-800">{{ $stats['total_messages'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Total Pesan</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-accent-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-accent-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800">{{ $stats['total_testimonials'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Testimoni</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800">{{ $stats['total_clients'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Klien</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-800">{{ $stats['total_products'] }}</p>
            <p class="text-xs text-slate-500 mt-1">Produk</p>
        </div>
    </div>

    {{-- Recent Messages --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
            <h2 class="text-sm font-bold text-slate-800">Pesan Masuk Terbaru</h2>
            <a href="{{ route('admin.messages.index') }}" class="text-xs font-medium text-primary-600 hover:text-primary-500 transition">Lihat Semua →</a>
        </div>

        @if($recentMessages->isEmpty())
            <div class="px-6 py-12 text-center">
                <svg class="w-12 h-12 text-slate-200 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <p class="text-sm text-slate-400">Belum ada pesan masuk.</p>
            </div>
        @else
            <div class="divide-y divide-slate-50">
                @foreach($recentMessages as $msg)
                    <a href="{{ route('admin.messages.show', $msg) }}" class="flex items-start gap-4 px-6 py-4 hover:bg-slate-50 transition group">
                        <div class="w-10 h-10 rounded-full {{ $msg->is_read ? 'bg-slate-100' : 'bg-primary-100' }} flex items-center justify-center shrink-0 mt-0.5">
                            <span class="text-xs font-bold {{ $msg->is_read ? 'text-slate-400' : 'text-primary-600' }}">{{ strtoupper(substr($msg->name, 0, 2)) }}</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <p class="text-sm font-semibold text-slate-800 truncate {{ !$msg->is_read ? 'text-slate-900' : '' }}">{{ $msg->name }}</p>
                                @if(!$msg->is_read)
                                    <span class="w-2 h-2 rounded-full bg-primary-500 shrink-0"></span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 truncate">{{ Str::limit($msg->message, 80) }}</p>
                        </div>
                        <span class="text-[10px] text-slate-400 shrink-0 mt-1">{{ $msg->created_at->diffForHumans() }}</span>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
