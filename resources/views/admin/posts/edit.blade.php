@extends('admin.layouts.app')

@section('title', 'Edit Artikel')
@section('page-title', 'Edit Artikel')

@section('content')
<div class="">
    <div class="mb-6">
        <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-primary-600 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar
        </a>
    </div>

    <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="bg-white border border-slate-100 shadow-sm rounded-2xl overflow-hidden p-6 sm:p-8 space-y-8">
        @csrf @method('PUT')
        
        <div class="space-y-5">
            <div>
                <label for="title" class="block text-sm font-medium text-slate-700 mb-1.5">Judul Artikel <span class="text-red-500">*</span></label>
                <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-lg font-bold text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition"
                       placeholder="Contoh: Tren Teknologi IT Tahun 2026">
                @error('title') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label for="category" class="block text-sm font-medium text-slate-700 mb-1.5">Kategori</label>
                    <input type="text" id="category" name="category" value="{{ old('category', $post->category) }}"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition"
                           placeholder="Misal: Edukasi, Pengumuman">
                    @error('category') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="author_name" class="block text-sm font-medium text-slate-700 mb-1.5">Nama Penulis</label>
                    <input type="text" id="author_name" name="author_name" value="{{ old('author_name', $post->author_name) }}"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition">
                    @error('author_name') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="tags" class="block text-sm font-medium text-slate-700 mb-1.5">Label / Tags</label>
                <input type="text" id="tags" name="tags" value="{{ old('tags', is_array($post->tags) ? implode(', ', $post->tags) : '') }}"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition"
                       placeholder="Pisahkan dengan koma: erp, software, bisnis">
                <p class="mt-1.5 text-[10px] text-slate-500">Membantu SEO pencarian artikel.</p>
                @error('tags') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="featured_image" class="block text-sm font-medium text-slate-700 mb-2">Gambar Utama (Thumbnail)</label>
                
                <div id="preview-container" class="mb-4 {{ $post->featured_image ? 'flex' : 'hidden' }} items-center gap-4 p-4 bg-slate-50 rounded-xl border border-slate-200">
                    <img id="image-preview" src="{{ $post->featured_image ? (\Illuminate\Support\Str::startsWith($post->featured_image, 'uploads/') ? asset($post->featured_image) : asset('storage/' . $post->featured_image)) : '' }}" alt="Preview" class="w-24 h-16 object-cover rounded-lg shadow-sm border border-slate-200">
                    <div>
                        <p class="text-sm font-semibold text-slate-700" id="preview-label">{{ $post->featured_image ? 'Gambar saat ini' : 'Pratinjau gambar baru' }}</p>
                        <p class="text-xs text-slate-500">Pilih gambar baru di bawah jika ingin mengganti.</p>
                    </div>
                </div>
                
                <div class="mt-1 flex justify-center px-6 py-6 border-2 border-slate-300 border-dashed rounded-xl bg-slate-50 hover:bg-slate-100 transition relative group">
                    <input id="featured_image" name="featured_image" type="file" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-slate-400 group-hover:text-primary-500 transition" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <div class="flex text-sm text-slate-600 justify-center">
                            <span class="text-primary-600 font-semibold">{{ $post->featured_image ? 'Ganti gambar' : 'Upload gambar' }}</span>
                        </div>
                        <p class="text-xs text-slate-500">PNG, JPG, WEBP maksimal 10MB. Rasio 16:9 disarankan.</p>
                    </div>
                </div>
                @error('featured_image') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="excerpt" class="block text-sm font-medium text-slate-700 mb-1.5">Ringkasan (Excerpt)</label>
                <textarea id="excerpt" name="excerpt" rows="2"
                          class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition resize-none"
                          placeholder="Ringkasan singkat yang muncul di daftar artikel atau saat di-share ke medsos...">{{ old('excerpt', $post->excerpt) }}</textarea>
                @error('excerpt') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="content" class="block text-sm font-medium text-slate-700 mb-1.5">Isi Artikel <span class="text-red-500">*</span></label>
                <textarea id="content" name="content" rows="15"
                          class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition"
                          placeholder="Ketik isi artikel disini...">{{ old('content', $post->content) }}</textarea>
                @error('content') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-3">Status Publikasi</label>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" class="sr-only peer" {{ old('is_published', $post->is_published) ? 'checked' : '' }}>
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-primary-600 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary-600"></div>
                        <span class="ml-3 text-sm font-medium text-slate-700">Tampilkan ke Publik</span>
                    </label>
                    <p class="mt-1 text-xs text-slate-500 ml-14">Tanggal publikasi tercatat saat ini: {{ $post->published_at ? $post->published_at->format('d M Y, H:i') : '-' }}</p>
                </div>

                <div>
                    <label for="published_at" class="block text-sm font-medium text-slate-700 mb-1.5">Ubah Jadwal Publikasi</label>
                    <input type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:bg-white focus:border-primary-500 focus:ring-1 focus:ring-primary-500 transition">
                    <p class="mt-1.5 text-[10px] text-slate-500">Anda dapat mengubah kapan artikel ini dijadwalkan tampil.</p>
                    @error('published_at') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="pt-6 border-t border-slate-100 flex items-center justify-end gap-3">
            <a href="{{ route('admin.posts.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-xl transition">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-500 transition shadow-sm">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create( document.querySelector( '#content' ), {
            toolbar: [ 'heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'insertTable', 'undo', 'redo' ]
        } )
        .catch( error => {
            console.error( error );
        } );

    // Image Preview logic
    document.getElementById('featured_image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const container = document.getElementById('preview-container');
                const img = document.getElementById('image-preview');
                const label = document.getElementById('preview-label');
                
                img.src = event.target.result;
                container.classList.remove('hidden');
                container.classList.add('flex');
                label.textContent = 'Pratinjau gambar baru';
            };
            reader.readAsDataURL(file);
        }
    });
</script>
<style>
/* Custom CKEditor Height */
.ck-editor__editable_inline {
    min-height: 400px;
    border-bottom-left-radius: 0.75rem !important;
    border-bottom-right-radius: 0.75rem !important;
}
.ck-toolbar {
    border-top-left-radius: 0.75rem !important;
    border-top-right-radius: 0.75rem !important;
}
</style>
@endpush
