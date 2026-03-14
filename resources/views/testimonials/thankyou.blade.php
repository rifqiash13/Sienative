@extends('layouts.app')

@section('title', 'Terima Kasih - Sienative')

@section('content')
<div class="relative min-h-[80vh] bg-slate-50 py-20 overflow-hidden flex items-center justify-center">
    <div class="relative z-10 w-full max-w-xl mx-auto px-4 text-center">
        
        <div class="w-24 h-24 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-8 shadow-xl shadow-green-500/20">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>

        <h1 class="text-3xl font-bold text-slate-800 mb-4">Terima Kasih Banyak!</h1>
        <p class="text-slate-600 mb-8 max-w-md mx-auto">
            Testimoni Anda telah berhasil kami terima. Masukan yang Anda berikan sangat berarti bagi seluruh tim Sienative untuk terus memberikan karya terbaik.
        </p>

        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white border border-slate-200 text-slate-700 font-semibold rounded-xl hover:bg-slate-50 transition shadow-sm">
            Kembali ke Beranda
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </a>
    </div>
</div>
@endsection
