@extends('layouts.app')

@section('title', 'Blog & Wawasan - Sienative Digital Indonesia')
@section('meta-description', 'Kumpulan artikel, berita, dan wawasan terbaru seputar dunia teknologi informasi, pengembangan software, ERP, dan transformasi digital.')
@section('meta-keywords', 'blog IT, artikel teknologi, berita Sienative, wawasan bisnis, ERP, transformasi digital')
@section('og-title', 'Blog & Wawasan - Sienative Digital Indonesia')
@section('og-description', 'Temukan artikel inspiratif seputar teknologi dan inovasi digital untuk mempercepat pertumbuhan bisnis Anda bersama Sienative.')
@section('canonical', route('blog.index'))

@section('content')
    {{-- Hero Section --}}
    <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
        <div class="absolute inset-0 dot-pattern opacity-10"></div>
        <div class="absolute top-20 left-20 w-72 h-72 bg-primary-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-80 h-80 bg-accent-600/10 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm text-xs font-medium text-primary-300 mb-6 border border-white/10 fade-in-up">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                Blog & Wawasan
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white mb-4 fade-in-up delay-100">Jelajahi Dunia <span class="gradient-text">Teknologi</span></h1>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto fade-in-up delay-200">Artikel edukatif, insight bisnis, dan pembaruan terbaru seputar transformasi digital untuk pertumbuhan usaha Anda.</p>
        </div>
    </section>

    {{-- Blog Grid --}}
    <section class="py-16 lg:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($posts->isEmpty())
                <div class="text-center py-20">
                    <svg class="w-20 h-20 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <p class="text-slate-500 font-medium">Belum ada artikel saat ini.</p>
                </div>
            @else
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                    @foreach($posts as $post)
                        <article class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-100 flex flex-col h-full" data-animate>
                            <a href="{{ route('blog.show', $post->slug) }}" class="block relative aspect-[16/10] overflow-hidden bg-slate-100">
                                @if($post->featured_image)
                                    <img src="{{ \Illuminate\Support\Str::startsWith($post->featured_image, 'uploads/') ? asset($post->featured_image) : asset('storage/' . $post->featured_image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-primary-300 bg-gradient-to-br from-primary-50 to-primary-100/50">
                                        <svg class="w-16 h-16 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif
                                
                                <div class="absolute top-4 left-4 flex gap-2">
                                    @if($post->category)
                                        <span class="inline-flex px-3 py-1 bg-white/90 backdrop-blur-sm text-primary-700 text-[10px] font-bold uppercase tracking-wider rounded-lg shadow-sm">
                                            {{ $post->category }}
                                        </span>
                                    @endif
                                </div>
                            </a>
                            
                            <div class="p-6 sm:p-8 flex flex-col flex-grow">
                                <div class="flex items-center gap-3 text-xs text-slate-500 mb-4">
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ \Carbon\Carbon::parse($post->published_at)->translatedFormat('d F Y') }}
                                    </span>
                                    <span>&bull;</span>
                                    <span class="flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                        {{ $post->author_name }}
                                    </span>
                                </div>

                                <h2 class="text-xl font-bold text-slate-800 mb-3 group-hover:text-primary-600 transition-colors line-clamp-2">
                                    <a href="{{ route('blog.show', $post->slug) }}" class="focus:outline-none">
                                        {{ $post->title }}
                                        <span class="absolute inset-0" aria-hidden="true"></span>
                                    </a>
                                </h2>
                                
                                @if($post->excerpt)
                                    <p class="text-slate-500 text-sm leading-relaxed line-clamp-3 mb-6 flex-grow">{{ $post->excerpt }}</p>
                                @endif

                                <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between">
                                    <div class="flex items-center gap-1 text-primary-600 text-sm font-semibold group-hover:text-primary-700 transition">
                                        Baca Artikel
                                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                    </div>
                                    @if($post->tags && count($post->tags) > 0)
                                        <span class="text-[10px] text-slate-400 font-medium">#{{ $post->tags[0] }}</span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($posts->hasPages())
                    <div class="mt-12 flex justify-center">
                        <div class="inline-flex bg-white shadow-sm rounded-xl py-2 px-3 border border-slate-100">
                            {{ $posts->links() }}
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
