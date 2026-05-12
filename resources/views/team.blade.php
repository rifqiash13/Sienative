@extends('layouts.app')

@section('title', 'Tim Kami - Sienative Digital Indonesia')
@section('meta-description', 'Kenali tim ahli di balik Sienative Digital Indonesia yang berdedikasi menciptakan solusi IT dan ERP inovatif untuk bisnis Anda.')
@section('meta-keywords', 'tim Sienative, ahli IT, developer, konsultan IT, Sienative Digital Indonesia')
@section('og-title', 'Tim Kami - Sienative Digital Indonesia')
@section('og-description', 'Kenali tim ahli di balik Sienative Digital Indonesia yang berdedikasi menciptakan solusi IT inovatif.')
@section('canonical', route('team'))

@section('content')
    {{-- Hero --}}
    <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
        <div class="absolute inset-0 dot-pattern opacity-10"></div>
        <div class="absolute top-20 left-20 w-72 h-72 bg-primary-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-80 h-80 bg-accent-600/10 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm text-xs font-medium text-primary-300 mb-6 border border-white/10 fade-in-up">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Talenta Terbaik Kami
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white mb-4 fade-in-up delay-100">Orang-Orang Hebat di <span class="gradient-text">Balik Layar</span></h1>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto fade-in-up delay-200">Kombinasi antara inovasi, keahlian teknis, dan dedikasi untuk menciptakan solusi digital terbaik bagi bisnis Anda.</p>
        </div>
    </section>

    {{-- Team Grid --}}
    <section class="py-16 lg:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if($employees->isEmpty())
                <div class="text-center py-20">
                    <svg class="w-20 h-20 text-slate-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <p class="text-slate-500 font-medium">Data tim belum tersedia saat ini.</p>
                </div>
            @else
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($employees as $employee)
                        <div class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 border border-slate-100 flex flex-col items-center text-center p-8" data-animate>
                            {{-- Photo --}}
                            <div class="w-32 h-32 rounded-full bg-slate-100 relative overflow-hidden mb-6 border-4 border-white shadow-lg group-hover:scale-105 transition-transform duration-500">
                                @if($employee->photo_path)
                                    <img src="{{ \Illuminate\Support\Str::startsWith($employee->photo_path, 'uploads/') ? asset($employee->photo_path) : asset('storage/' . $employee->photo_path) }}" alt="{{ $employee->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary-50 to-accent-50 text-primary-300">
                                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </div>
                                @endif
                            </div>

                            {{-- Content --}}
                            <h3 class="text-lg font-bold text-slate-800 mb-1 group-hover:text-primary-600 transition-colors">{{ $employee->name }}</h3>
                            <p class="text-xs font-semibold text-primary-500 mb-4 px-3 py-1 bg-primary-50 rounded-full">{{ $employee->position }}</p>
                            
                            @if($employee->bio)
                                <p class="text-sm text-slate-500 line-clamp-3 mb-6 flex-grow">{{ $employee->bio }}</p>
                            @endif

                            {{-- Socials --}}
                            <div class="flex items-center gap-3 mt-auto pt-4 border-t border-slate-100 w-full justify-center">
                                @if($employee->linkedin_url)
                                    <a href="{{ $employee->linkedin_url }}" target="_blank" rel="noopener" class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-[#0a66c2] hover:bg-[#0a66c2]/10 transition-colors">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                                    </a>
                                @endif
                                @if($employee->email)
                                    <a href="mailto:{{ $employee->email }}" class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-400 hover:text-primary-600 hover:bg-primary-50 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- CTA --}}
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mb-4">Tertarik Bergabung dengan Tim Kami?</h2>
            <p class="text-slate-500 mb-8 max-w-xl mx-auto">Kami selalu mencari talenta berbakat untuk mewujudkan solusi digital masa depan.</p>
            <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'hello@sienative.co.id') }}" class="inline-flex w-full sm:w-auto justify-center items-center gap-2 px-6 py-3 sm:px-8 sm:py-3.5 text-sm sm:text-base bg-slate-900 text-white font-bold rounded-2xl shadow-lg hover:shadow-xl hover:scale-[1.02] transition-all duration-300">
                Peluang Karir
                <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </section>
@endsection
