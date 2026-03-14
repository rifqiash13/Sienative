@extends('layouts.app')

@section('title', 'Tautan Tidak Berlaku - Sienative')

@section('content')
<div class="relative min-h-[80vh] bg-slate-50 py-20 overflow-hidden flex items-center justify-center">
    <div class="relative z-10 w-full max-w-xl mx-auto px-4 text-center">
        
        <div class="w-24 h-24 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-8">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>

        <h1 class="text-3xl font-bold text-slate-800 mb-4">Masa Berlaku Tautan Habis</h1>
        <p class="text-slate-600 mb-8 max-w-md mx-auto">
            Maaf, tautan testimoni ini sudah tidak berlaku lagi. Jika Anda masih ingin memberikan masukan, silakan hubungi tim kami untuk mendapatkan tautan baru.
        </p>

        <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-6 py-3 bg-primary-600 border border-transparent text-white font-medium rounded-xl hover:bg-primary-500 transition shadow-sm">
            Hubungi Sienative
        </a>
    </div>
</div>
@endsection
