@extends('layouts.app')

@section('title', 'Hubungi Kami - Konsultasi Gratis IT & Pembuatan Aplikasi')
@section('meta-description', 'Hubungi Sienative Digital Indonesia untuk kebutuhan pengembangan web, aplikasi mobile, sistem ERP, dan konsultasi IT untuk perusahaan Anda.')
@section('meta-keywords', 'Hubungi Sienative, Kontak IT Consultant, Konsultasi IT Gratis, Penawaran Harga Aplikasi')
@section('og-title', 'Hubungi Sienative Sekarang')
@section('og-description', 'Punya ide proyek IT? Mari jadwalkan pertemuan atau telepon untuk mendiskusikan kebutuhan Anda.')
@section('canonical', route('contact'))

@section('content')
    {{-- Hero Section --}}
    <section class="relative pt-32 pb-20 overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
        <div class="absolute inset-0 dot-pattern opacity-10"></div>
        <div class="absolute top-20 right-20 w-72 h-72 bg-primary-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-80 h-80 bg-accent-600/10 rounded-full blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 backdrop-blur-sm text-xs font-medium text-primary-300 mb-6 border border-white/10 fade-in-up">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Mari Terhubung
            </div>
            <h1 class="text-4xl sm:text-5xl font-extrabold text-white mb-4 fade-in-up delay-100">Hubungi <span class="gradient-text">Tim Ahli</span> Kami</h1>
            <p class="text-lg text-slate-400 max-w-2xl mx-auto fade-in-up delay-200">Kirimkan pesan Anda, jadwalkan meeting, atau sapa kami secara langsung. Kami siap membantu.</p>
        </div>
    </section>

    {{-- Content --}}
    <div class="py-12 bg-slate-50">
        @include('sections.contact')
    </div>

@endsection
