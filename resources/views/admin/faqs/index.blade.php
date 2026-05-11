@extends('admin.layouts.app')

@section('title', 'Daftar FAQ')
@section('page-title', 'Kelola FAQ')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-slate-500">Kelola daftar pertanyaan dan jawaban yang sering diajukan.</p>
    <a href="{{ route('admin.faqs.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah FAQ
    </a>
</div>

@if(session('success'))
    <div class="mb-6 bg-accent-50 border border-accent-200 text-accent-700 px-5 py-3 rounded-xl text-sm flex items-center gap-2">
        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
@endif

<div class="bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden">
    <div class="w-full overflow-hidden">
        <table class="w-full text-left text-sm text-slate-600 whitespace-normal break-words">
            <thead class="bg-slate-50/50 border-b border-slate-100 text-slate-500">
                <tr>
                    <th class="px-3 sm:px-6 py-4 font-medium w-16 text-center">No</th>
                    <th class="px-3 sm:px-6 py-4 font-medium">Point Pertanyaan / Jawaban</th>
                    <th class="px-3 sm:px-6 py-4 font-medium text-center w-28">Urutan</th>
                    <th class="px-3 sm:px-6 py-4 font-medium text-center w-32">Status</th>
                    <th class="px-3 sm:px-6 py-4 font-medium text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($faqs as $faq)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-3 sm:px-6 py-4 text-center">{{ $faqs->firstItem() + $loop->index }}</td>
                        <td class="px-3 sm:px-6 py-4">
                            <p class="font-semibold text-slate-800 mb-1">{{ $faq->question }}</p>
                            <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $faq->answer }}</p>
                        </td>
                        <td class="px-3 sm:px-6 py-4 text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-50 text-slate-600 font-medium border border-slate-100">{{ $faq->sort_order }}</span>
                        </td>
                        <td class="px-3 sm:px-6 py-4">
                            <form action="{{ route('admin.faqs.toggle', $faq) }}" method="POST" class="flex justify-center">
                                @csrf @method('PATCH')
                                <button type="submit" class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary-600 focus:ring-offset-2 {{ $faq->is_active ? 'bg-primary-600' : 'bg-slate-200' }}">
                                    <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $faq->is_active ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                </button>
                            </form>
                        </td>
                        <td class="px-3 sm:px-6 py-4">
                            <div class="flex items-center justify-center gap-2 lg:opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('admin.faqs.edit', $faq) }}" class="p-2 text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus FAQ ini?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-500">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-slate-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Belum ada data FAQ
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($faqs->hasPages())
        <div class="px-3 sm:px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $faqs->links() }}
        </div>
    @endif
</div>
@endsection
