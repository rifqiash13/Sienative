@extends('admin.layouts.app')

@section('title', 'Daftar Artikel Blog')
@section('page-title', 'Kelola Blog')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <p class="text-sm text-slate-500">Kelola artikel atau berita seputar perusahaan Anda.</p>
    <a href="{{ route('admin.posts.create') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-2 px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tulis Artikel Baru
    </a>
</div>

<div class="bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden mt-6">
    <div class="w-full overflow-hidden">
        <table class="w-full text-left text-sm text-slate-600 whitespace-normal break-words">
            <thead class="bg-slate-50/50 border-b border-slate-100 text-slate-500">
                <tr>
                    <th class="px-3 sm:px-6 py-4 font-medium w-24 hidden sm:table-cell">Gambar</th>
                    <th class="px-3 sm:px-6 py-4 font-medium">Informasi Artikel</th>
                    <th class="px-3 sm:px-6 py-4 font-medium text-center w-32 hidden md:table-cell">Kategori</th>
                    <th class="px-3 sm:px-6 py-4 font-medium text-center w-36 hidden lg:table-cell">Tanggal Publish</th>
                    <th class="px-3 sm:px-6 py-4 font-medium text-center">Status</th>
                    <th class="px-3 sm:px-6 py-4 font-medium text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($posts as $post)
                    <tr class="hover:bg-slate-50/50 transition-colors group">
                        <td class="px-3 sm:px-6 py-4 hidden sm:table-cell">
                            @if($post->featured_image)
                                <img src="{{ \Illuminate\Support\Str::startsWith($post->featured_image, 'uploads/') ? asset($post->featured_image) : asset('storage/' . $post->featured_image) }}" alt="Thumbnail" class="w-16 h-12 rounded bg-slate-100 object-cover shadow-sm border border-slate-200">
                            @else
                                <div class="w-16 h-12 rounded bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            @endif
                        </td>
                        <td class="px-3 sm:px-6 py-4">
                            <p class="font-bold text-slate-800 mb-1 max-w-xs truncate">{{ $post->title }}</p>
                            <p class="text-[11px] text-slate-400">Oleh: <span class="text-slate-500 font-medium">{{ $post->author_name }}</span></p>
                            @if($post->tags)
                                <div class="mt-2 flex flex-wrap gap-1">
                                    @foreach(array_slice($post->tags, 0, 3) as $tag)
                                        <span class="inline-block px-1.5 py-0.5 bg-slate-100 text-slate-500 rounded text-[10px]">{{ $tag }}</span>
                                    @endforeach
                                    @if(count($post->tags) > 3)
                                        <span class="inline-block px-1.5 py-0.5 bg-slate-100 text-slate-500 rounded text-[10px]">+{{ count($post->tags) - 3 }}</span>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="px-3 sm:px-6 py-4 text-center hidden md:table-cell">
                            @if($post->category)
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-lg bg-primary-50 text-primary-600 border border-primary-100">{{ $post->category }}</span>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-3 sm:px-6 py-4 text-center hidden lg:table-cell">
                            @if($post->published_at)
                                <div class="text-xs text-slate-600 font-medium">{{ $post->published_at->format('d M Y') }}</div>
                                <div class="text-[10px] text-slate-400">{{ $post->published_at->format('H:i') }} WIB</div>
                            @else
                                <span class="text-xs text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-3 sm:px-6 py-4">
                            <form action="{{ route('admin.posts.toggle', $post) }}" method="POST" class="flex justify-center">
                                @csrf @method('PATCH')
                                <button type="submit" class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary-600 focus:ring-offset-2 {{ $post->is_published ? 'bg-primary-600' : 'bg-slate-200' }}" title="{{ $post->is_published ? 'Batalkan Publikasi' : 'Publikasikan' }}">
                                    <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out {{ $post->is_published ? 'translate-x-5' : 'translate-x-0' }}"></span>
                                </button>
                            </form>
                        </td>
                        <td class="px-3 sm:px-6 py-4">
                            <div class="flex items-center justify-center gap-2 lg:opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('admin.posts.edit', $post) }}" class="p-2 text-slate-400 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');">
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
                        <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-slate-200 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                                Belum ada artikel
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($posts->hasPages())
        <div class="px-3 sm:px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $posts->links() }}
        </div>
    @endif
</div>
@endsection
