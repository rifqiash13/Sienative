@extends('layouts.app')

@section('title', 'Testimoni Sudah Diterima - Sienative')

@section('content')
<div class="relative min-h-[80vh] bg-slate-50 py-20 overflow-hidden flex items-center justify-center">
    <div class="relative z-10 w-full max-w-xl mx-auto px-4 text-center">
        
        <div class="w-24 h-24 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-8">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>

        <h1 class="text-3xl font-bold text-slate-800 mb-4">Testimoni Sudah Kami Terima</h1>
        <p class="text-slate-600 mb-8 max-w-md mx-auto">
            Anda sudah pernah mengisi form testimoni menggunakan tautan ini sebelumnya. Terima kasih atas kontribusinya!
        </p>

        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-slate-200 text-slate-700 font-semibold rounded-xl hover:bg-slate-50 transition shadow-sm">
            Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
