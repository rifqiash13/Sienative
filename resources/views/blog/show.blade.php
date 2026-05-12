@extends('layouts.app')

@section('title', $post->title . ' - Blog Sienative')
@section('meta-description', Str::limit(strip_tags($post->excerpt ?: $post->content), 150))
@section('meta-keywords', is_array($post->tags) ? implode(', ', $post->tags) : '')
@section('og-title', $post->title)
@section('og-description', Str::limit(strip_tags($post->excerpt ?: $post->content), 150))
@if($post->featured_image)
    @section('og-image', \Illuminate\Support\Str::startsWith($post->featured_image, 'uploads/') ? asset($post->featured_image) : asset('storage/' . $post->featured_image))
@endif
@section('canonical', route('blog.show', $post->slug))

@section('content')
    {{-- Article Header --}}
    <section class="relative pt-32 pb-16 lg:pb-24 border-b border-slate-100 bg-slate-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center pt-8">
            <div class="flex flex-wrap items-center justify-center gap-3 mb-6">
                @if($post->category)
                    <span class="inline-flex px-3 py-1 bg-primary-50 text-primary-700 text-xs font-bold uppercase tracking-wider rounded-lg border border-primary-100">
                        {{ $post->category }}
                    </span>
                @endif
                <span class="text-slate-400">&bull;</span>
                <span class="text-sm font-medium text-slate-500">{{ \Carbon\Carbon::parse($post->published_at)->translatedFormat('d F Y') }}</span>
                <span class="text-slate-400">&bull;</span>
                <span class="text-sm font-medium text-slate-800">{{ $post->author_name }}</span>
            </div>
            
            <h1 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 leading-tight mb-8">
                {{ $post->title }}
            </h1>

            @if($post->excerpt)
                <p class="text-lg text-slate-600 max-w-3xl mx-auto mb-8 leading-relaxed">
                    {{ $post->excerpt }}
                </p>
            @endif

            {{-- Share & Tags --}}
            <div class="flex flex-col sm:flex-row items-center justify-center gap-6 mt-8">
                @if($post->tags && count($post->tags) > 0)
                    <div class="flex flex-wrap justify-center gap-2">
                        @foreach($post->tags as $tag)
                            <span class="px-3 py-1 bg-white border border-slate-200 text-slate-600 text-xs font-medium rounded-full">#{{ $tag }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Article Content --}}
    <section class="py-12 lg:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($post->featured_image)
                <div class="rounded-3xl overflow-hidden shadow-lg mb-12 border border-slate-100">
                    <img src="{{ \Illuminate\Support\Str::startsWith($post->featured_image, 'uploads/') ? asset($post->featured_image) : asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-auto aspect-[21/9] object-cover">
                </div>
            @endif

            <article class="prose prose-lg prose-slate max-w-none prose-headings:font-bold prose-headings:text-slate-900 prose-a:text-primary-600 hover:prose-a:text-primary-500 prose-img:rounded-2xl prose-img:border prose-img:border-slate-100">
                @if($post->content != strip_tags($post->content))
                    {!! $post->content !!}
                @else
                    {!! nl2br(e($post->content)) !!}
                @endif
            </article>

            {{-- Post Navigation / Share CTA --}}
            <div class="mt-16 pt-8 border-t border-slate-200">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-6 bg-slate-50 p-6 rounded-2xl border border-slate-100">
                    <div>
                        <h4 class="text-sm font-bold text-slate-900 mb-1">Bagikan Artikel Ini</h4>
                        <p class="text-xs text-slate-500">Sebarkan manfaat jika konten ini membantu Anda.</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="https://wa.me/?text={{ urlencode($post->title . ' - ' . route('blog.show', $post->slug)) }}" target="_blank" rel="noopener" class="w-10 h-10 rounded-full bg-[#25D366]/10 text-[#25D366] hover:bg-[#25D366] hover:text-white flex items-center justify-center transition-all duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(route('blog.show', $post->slug)) }}" target="_blank" rel="noopener" class="w-10 h-10 rounded-full bg-slate-900/5 text-slate-700 hover:bg-slate-900 hover:text-white flex items-center justify-center transition-all duration-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                        </a>
                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(route('blog.show', $post->slug)) }}&title={{ urlencode($post->title) }}" target="_blank" rel="noopener" class="w-10 h-10 rounded-full bg-[#0a66c2]/10 text-[#0a66c2] hover:bg-[#0a66c2] hover:text-white flex items-center justify-center transition-all duration-300">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            
        </div>
    </section>

    {{-- Related Posts --}}
    @if($relatedPosts->count() > 0)
        <section class="py-16 bg-slate-50 border-t border-slate-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-2xl font-bold text-slate-900">Artikel Terkait</h3>
                    <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-primary-600 hover:text-primary-700 flex items-center gap-1">
                        Lihat Semua Artikel
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    @foreach($relatedPosts as $related)
                        <a href="{{ route('blog.show', $related->slug) }}" class="group block">
                            <div class="aspect-[16/10] rounded-2xl overflow-hidden mb-4 bg-slate-200">
                                @if($related->featured_image)
                                    <img src="{{ \Illuminate\Support\Str::startsWith($related->featured_image, 'uploads/') ? asset($related->featured_image) : asset('storage/' . $related->featured_image) }}" alt="{{ $related->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @endif
                            </div>
                            @if($related->category)
                                <p class="text-[10px] font-bold uppercase tracking-wider text-primary-600 mb-2">{{ $related->category }}</p>
                            @endif
                            <h4 class="text-lg font-bold text-slate-800 mb-2 group-hover:text-primary-600 transition-colors line-clamp-2">{{ $related->title }}</h4>
                            <p class="text-sm text-slate-500 flex items-center gap-2">
                                <span>{{ \Carbon\Carbon::parse($related->published_at)->translatedFormat('d F Y') }}</span>
                                <span>&bull;</span>
                                <span>{{ $related->author_name }}</span>
                            </p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
