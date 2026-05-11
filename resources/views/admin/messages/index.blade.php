@extends('admin.layouts.app')

@section('title', 'Pesan Masuk')
@section('page-title', 'Pesan Masuk')

@section('content')
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <p class="text-sm text-slate-500">Kelola pesan yang masuk dari form kontak di website.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.messages.index') }}" class="px-3 py-2 text-xs font-medium rounded-lg {{ !request('filter') ? 'bg-primary-600 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }} transition">Semua</a>
            <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}" class="px-3 py-2 text-xs font-medium rounded-lg {{ request('filter') === 'unread' ? 'bg-primary-600 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }} transition">Belum Dibaca</a>
            <a href="{{ route('admin.messages.index', ['filter' => 'read']) }}" class="px-3 py-2 text-xs font-medium rounded-lg {{ request('filter') === 'read' ? 'bg-primary-600 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }} transition">Sudah Dibaca</a>
        </div>
    </div>

    {{-- Search --}}
    <div class="mb-6">
        <form method="GET" action="{{ route('admin.messages.index') }}" class="flex flex-col sm:flex-row gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, atau pesan..."
                class="flex-1 w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition">
            @if(request('filter'))
                <input type="hidden" name="filter" value="{{ request('filter') }}">
            @endif
            <button type="submit" class="w-full sm:w-auto px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition">Cari</button>
        </form>
    </div>

    {{-- Messages Table --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        @if($messages->isEmpty())
            <div class="px-6 py-16 text-center">
                <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <p class="text-sm text-slate-500 font-medium">Tidak ada pesan ditemukan.</p>
                <p class="text-xs text-slate-400 mt-1">Pesan dari pengunjung website akan muncul di sini.</p>
            </div>
        @else
            <div class="w-full overflow-hidden">
                <table class="w-full text-left whitespace-normal break-words">
                    <thead>
                        <tr class="border-b border-slate-100">
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Pengirim</th>
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider hidden sm:table-cell">Layanan</th>
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider hidden md:table-cell">Pesan</th>
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider whitespace-nowrap w-24">Waktu</th>
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider text-right w-20">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($messages as $msg)
                            <tr class="hover:bg-slate-50 transition {{ !$msg->is_read ? 'bg-primary-50/30' : '' }}">
                                <td class="px-3 sm:px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full {{ $msg->is_read ? 'bg-slate-100' : 'bg-primary-100' }} flex items-center justify-center shrink-0">
                                            <span class="text-xs font-bold {{ $msg->is_read ? 'text-slate-400' : 'text-primary-600' }}">{{ strtoupper(substr($msg->name, 0, 2)) }}</span>
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-slate-800">{{ $msg->name }}</p>
                                            <p class="text-[11px] text-slate-400 break-all">{{ $msg->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-4 hidden sm:table-cell">
                                    @if($msg->service)
                                        <span class="px-2 py-1 text-[10px] font-medium text-primary-700 bg-primary-50 border border-primary-100 rounded-lg">{{ ucfirst($msg->service) }}</span>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                                <td class="px-3 sm:px-6 py-4 hidden md:table-cell">
                                    <p class="text-sm text-slate-500 truncate max-w-xs">{{ Str::limit($msg->message, 60) }}</p>
                                </td>
                                <td class="px-3 sm:px-6 py-4 whitespace-nowrap">
                                    <span class="text-xs text-slate-400">{{ $msg->created_at->diffForHumans() }}</span>
                                </td>
                                <td class="px-3 sm:px-6 py-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <a href="{{ route('admin.messages.show', $msg) }}" class="p-1.5 text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition" title="Lihat">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition" title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($messages->hasPages())
                <div class="px-3 sm:px-6 py-4 border-t border-slate-100">
                    {{ $messages->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
