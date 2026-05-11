@extends('admin.layouts.app')

@section('title', 'Testimoni')
@section('page-title', 'Testimoni')

@section('content')
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <p class="text-sm text-slate-500">Kelola testimoni dari klien yang ditampilkan di website.</p>
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
            <a href="{{ route('admin.testimonials.generate') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-2 px-4 py-2.5 bg-slate-100 text-slate-700 text-sm font-medium rounded-xl hover:bg-slate-200 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                Generate Tautan
            </a>
            <a href="{{ route('admin.testimonials.create') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-2 px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Manual
            </a>
        </div>
    </div>

    {{-- Generated Link Alert --}}
    @if(session('generated_link'))
    <div class="mb-6 p-4 bg-green-50/80 border border-green-100 rounded-2xl">
        <div class="flex items-start gap-4">
            <div class="p-2 bg-green-100 rounded-xl text-green-600 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div class="flex-1">
                <h3 class="text-sm font-bold text-green-800">Tautan Berhasil Dibuat!</h3>
                <p class="text-xs text-green-700 mt-1 mb-3">Kirimkan tautan unik di bawah ini kepada klien Anda untuk mengisi testimoni secara mandiri.</p>
                
                <div class="flex items-center gap-2">
                    <input type="text" id="generated-link-input" value="{{ session('generated_link') }}" readonly
                           class="flex-1 bg-white border border-green-200 text-green-800 text-sm rounded-xl px-4 py-2 focus:outline-none focus:ring-1 focus:ring-green-500 transition cursor-text">
                    <button type="button" onclick="copyGeneratedLink()" id="copy-link-btn"
                            class="inline-flex items-center justify-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-xl hover:bg-green-700 transition">
                        <span>Salin</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Search --}}
    <div class="mb-6">
        <form method="GET" action="{{ route('admin.testimonials.index') }}" class="flex flex-col sm:flex-row gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, perusahaan, atau isi testimoni..."
                class="flex-1 w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition">
            <button type="submit" class="w-full sm:w-auto px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition">Cari</button>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        @if($testimonials->isEmpty())
            <div class="px-6 py-16 text-center">
                <svg class="w-16 h-16 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                <p class="text-sm text-slate-500 font-medium">Belum ada testimoni.</p>
                <p class="text-xs text-slate-400 mt-1">Mulai tambahkan testimoni dari klien Anda.</p>
            </div>
        @else
            <div class="w-full overflow-hidden">
                <table class="w-full text-left whitespace-normal break-words">
                    <thead>
                        <tr class="border-b border-slate-100">
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Klien</th>
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider hidden md:table-cell">Testimoni</th>
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Rating</th>
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-400 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($testimonials as $testimonial)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-3 sm:px-6 py-4">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">{{ $testimonial->name }}</p>
                                        <p class="text-xs text-slate-400">{{ $testimonial->position }}{{ $testimonial->company ? ' - ' . $testimonial->company : '' }}</p>
                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-4 hidden md:table-cell">
                                    <p class="text-sm text-slate-500 truncate max-w-xs">{{ Str::limit($testimonial->content, 80) }}</p>
                                </td>
                                <td class="px-3 sm:px-6 py-4">
                                    <div class="flex items-center gap-0.5">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-3.5 h-3.5 {{ $i <= $testimonial->rating ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-4">
                                    <form method="POST" action="{{ route('admin.testimonials.toggle', $testimonial) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="px-2.5 py-1 text-[10px] font-bold rounded-full transition {{ $testimonial->is_active ? 'bg-accent-50 text-accent-700 border border-accent-200 hover:bg-accent-100' : 'bg-slate-50 text-slate-400 border border-slate-200 hover:bg-slate-100' }}">
                                            {{ $testimonial->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-3 sm:px-6 py-4">
                                    <div class="flex items-center gap-1">
                                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="p-1.5 text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" onsubmit="return confirm('Yakin ingin menghapus testimoni ini?')">
                                            @csrf @method('DELETE')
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

            @if($testimonials->hasPages())
                <div class="px-3 sm:px-6 py-4 border-t border-slate-100">
                    {{ $testimonials->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- Invitations Section --}}
    @if($invitations->isNotEmpty())
        <div class="mt-12 mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-800">Riwayat Tautan Testimoni</h2>
                <p class="text-xs text-slate-500 mt-1">Daftar tautan unik yang pernah di-generate untuk klien.</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-8">
            <div class="w-full overflow-hidden">
                <table class="w-full text-left whitespace-normal break-words">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50/50">
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Klien / Proyek</th>
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Tautan</th>
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-3 sm:px-6 py-3 text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Dibuat Pada</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($invitations as $invitation)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-3 sm:px-6 py-4">
                                    <p class="text-sm font-semibold text-slate-800">{{ $invitation->client_name }}</p>
                                    <p class="text-xs text-slate-500">{{ $invitation->project_title ?: $invitation->company_name ?: '-' }}</p>
                                </td>
                                <td class="px-3 sm:px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <input type="text" value="{{ $invitation->getPublicUrl() }}" readonly class="text-xs bg-slate-100 border-none rounded py-1 px-2 w-48 text-slate-600 focus:ring-0">
                                        <button type="button" onclick="copyText('{{ $invitation->getPublicUrl() }}', this)" class="p-1.5 text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition" title="Salin Tautan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        </button>
                                    </div>
                                </td>
                                <td class="px-3 sm:px-6 py-4">
                                    @if($invitation->status === 'completed')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-medium bg-green-50 text-green-700 border border-green-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Disubmit
                                        </span>
                                    @elseif($invitation->isExpired())
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-medium bg-red-50 text-red-700 border border-red-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Kedaluwarsa
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Menunggu
                                        </span>
                                    @endif
                                </td>
                                <td class="px-3 sm:px-6 py-4 text-xs text-slate-500">
                                    {{ $invitation->created_at->format('d M Y') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

@push('scripts')
<script>
    function copyGeneratedLink() {
        var copyText = document.getElementById("generated-link-input");
        if(copyText) {
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            document.execCommand("copy");
            
            var btn = document.getElementById("copy-link-btn");
            var originalHtml = btn.innerHTML;
            
            btn.innerHTML = '<svg class="w-4 h-4 mr-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Tersalin!';
            btn.classList.replace('bg-green-600', 'bg-slate-700');
            btn.classList.replace('hover:bg-green-700', 'hover:bg-slate-800');
            
            setTimeout(function() {
                btn.innerHTML = originalHtml;
                btn.classList.replace('bg-slate-700', 'bg-green-600');
                btn.classList.replace('hover:bg-slate-800', 'hover:bg-green-700');
            }, 3000);
        }
    }

    function copyText(text, btn) {
        var dummy = document.createElement("textarea");
        document.body.appendChild(dummy);
        dummy.value = text;
        dummy.select();
        document.execCommand("copy");
        document.body.removeChild(dummy);
        
        var originalHtml = btn.innerHTML;
        btn.innerHTML = '<svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
        btn.classList.add('bg-green-50');
        
        setTimeout(function() {
            btn.innerHTML = originalHtml;
            btn.classList.remove('bg-green-50');
        }, 3000);
    }
</script>
@endpush
@endsection
