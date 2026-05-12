@extends('layouts.app')

@section('title', 'Portfolio Proyek IT - Sienative Digital Indonesia')
@section('meta-description', 'Lihat portfolio proyek IT yang telah diselesaikan oleh Sienative Digital Indonesia. ERP, POS, Website, dan solusi digital lainnya.')
@section('meta-keywords', 'portfolio IT, proyek software, ERP, POS, website company profile, Sienative Digital Indonesia')
@section('og-title', 'Portfolio Proyek IT - Sienative Digital Indonesia')
@section('og-description', 'Lihat berbagai proyek yang telah kami selesaikan untuk klien-klien kami di berbagai industri.')
@section('canonical', route('portfolio'))
@section('content')
    {{-- Hero --}}
    <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
        <div class="absolute inset-0 dot-pattern opacity-10"></div>
        <div class="absolute top-20 right-20 w-72 h-72 bg-primary-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-80 h-80 bg-accent-600/10 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm text-xs font-medium text-primary-300 mb-6 border border-white/10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                Portfolio Kami
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white mb-4">Proyek yang Telah <span class="gradient-text">Kami Kerjakan</span></h1>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto">Lihat berbagai proyek yang telah kami selesaikan untuk klien-klien kami di berbagai industri.</p>
        </div>
    </section>

    {{-- Filter --}}
    @if($categories->isNotEmpty())
    <section class="bg-white border-b border-slate-100 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 py-4 overflow-x-auto scrollbar-hide">
                <a href="{{ route('portfolio') }}"
                   class="px-4 py-2 rounded-full text-sm font-medium transition whitespace-nowrap {{ !request('category') ? 'bg-primary-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    Semua
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('portfolio', ['category' => $category]) }}"
                       class="px-4 py-2 rounded-full text-sm font-medium transition whitespace-nowrap {{ request('category') === $category ? 'bg-primary-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $category }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Projects Grid --}}
    <section class="py-16 lg:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($projects->isEmpty())
                <div class="text-center py-20">
                    <svg class="w-20 h-20 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    <p class="text-slate-500 font-medium">Belum ada proyek untuk ditampilkan.</p>
                </div>
            @else
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($projects as $project)
                        <div class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 border border-slate-100" data-animate>
                            {{-- Image --}}
                            <div class="aspect-video bg-slate-100 relative overflow-hidden">
                                @if($project->image_path)
                                    <img src="{{ \Illuminate\Support\Str::startsWith($project->image_path, 'uploads/') ? asset($project->image_path) : asset('storage/' . $project->image_path) }}" alt="{{ $project->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-50 to-accent-50">
                                        <svg class="w-16 h-16 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    </div>
                                @endif

                                {{-- Category Badge --}}
                                @if($project->category)
                                    <span class="absolute top-4 left-4 px-3 py-1 text-xs font-bold bg-white/90 backdrop-blur-sm text-slate-700 rounded-full shadow-sm">{{ $project->category }}</span>
                                @endif

                                {{-- Overlay Link --}}
                                @if($project->project_url)
                                    <a href="{{ $project->project_url }}" target="_blank" rel="noopener"
                                       class="absolute inset-0 bg-primary-600/80 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-primary-600 text-sm font-bold rounded-full shadow-lg">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                            Lihat Proyek
                                        </span>
                                    </a>
                                @endif
                            </div>

                            {{-- Content --}}
                            <div class="p-6">
                                <h3 class="text-lg font-bold text-slate-800 mb-2 group-hover:text-primary-600 transition-colors">{{ $project->title }}</h3>
                                @if($project->client_name)
                                    <p class="text-xs text-primary-600 font-semibold mb-3">{{ $project->client_name }}</p>
                                @endif
                                <p class="text-sm text-slate-500 leading-relaxed line-clamp-3">{{ $project->description }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($projects->hasPages())
                    <div class="mt-12 flex justify-center">
                        {{ $projects->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-4">Punya Proyek yang Ingin Diwujudkan?</h2>
            <p class="text-slate-500 mb-8 max-w-xl mx-auto">Hubungi kami untuk konsultasi gratis dan diskusikan bagaimana kami bisa membantu bisnis Anda.</p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
                <a href="{{ route('home') }}#contact" class="w-full sm:w-auto text-center px-6 py-3 sm:px-8 sm:py-3.5 bg-gradient-to-r from-primary-600 to-primary-500 text-white font-bold text-sm sm:text-base rounded-2xl shadow-lg shadow-primary-600/20 hover:shadow-primary-500/40 hover:scale-[1.02] transition-all duration-300">
                    Hubungi Kami
                </a>
                <a href="{{ route('home') }}" class="w-full sm:w-auto text-center px-6 py-3 sm:px-8 sm:py-3.5 bg-slate-100 text-slate-700 font-medium text-sm sm:text-base rounded-2xl hover:bg-slate-200 transition">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>
@endsection
