@extends('admin.layouts.app')

@section('title', 'Detail Pesan')
@section('page-title', 'Detail Pesan')

@section('content')
    {{-- Back button --}}
    <div class="mb-6">
        <a href="{{ route('admin.messages.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-primary-600 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Pesan Masuk
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        {{-- Header --}}
        <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-primary-100 flex items-center justify-center">
                    <span class="text-sm font-bold text-primary-600">{{ strtoupper(substr($message->name, 0, 2)) }}</span>
                </div>
                <div>
                    <h2 class="text-base font-bold text-slate-800">{{ $message->name }}</h2>
                    <p class="text-sm text-slate-500">{{ $message->email }}</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 text-[10px] font-medium {{ $message->is_read ? 'text-slate-500 bg-slate-100' : 'text-primary-600 bg-primary-50 border border-primary-100' }} rounded-lg">
                    {{ $message->is_read ? 'Sudah Dibaca' : 'Baru' }}
                </span>
                <span class="text-xs text-slate-400">{{ $message->created_at->format('d M Y, H:i') }}</span>
            </div>
        </div>

        {{-- Details --}}
        <div class="px-6 py-5 space-y-4 border-b border-slate-100">
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Perusahaan</p>
                    <p class="text-sm text-slate-700">{{ $message->company ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-1">Layanan</p>
                    @if($message->service)
                        <span class="px-2 py-1 text-xs font-medium text-primary-700 bg-primary-50 border border-primary-100 rounded-lg">{{ ucfirst($message->service) }}</span>
                    @else
                        <p class="text-sm text-slate-700">-</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Message Body --}}
        <div class="px-6 py-6">
            <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider mb-3">Pesan</p>
            <div class="bg-slate-50 rounded-xl p-5 border border-slate-100">
                <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $message->message }}</p>
            </div>
        </div>

        {{-- Actions --}}
        <div class="px-3 sm:px-6 py-4 border-t border-slate-100 flex items-center justify-between">
            <a href="mailto:{{ $message->email }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-primary-600 rounded-xl hover:bg-primary-500 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Balas via Email
            </a>
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-red-600 bg-red-50 border border-red-100 rounded-xl hover:bg-red-100 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Hapus
                </button>
            </form>
        </div>
    </div>
@endsection
