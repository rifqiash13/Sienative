<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - {{ \App\Models\Setting::get('company_name', 'Sienative') }} Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('SDI.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('SDI.png') }}">

    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-50 font-sans antialiased min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                @php
                    $companyLogo = \App\Models\Setting::get('company_logo');
                    $companyName = \App\Models\Setting::get('company_name', 'Sienative Digital Indonesia');
                    $nameParts = explode(' ', $companyName, 2);
                    $firstName = $nameParts[0] ?? 'Sienative';
                    $restName = $nameParts[1] ?? 'Digital Indonesia';
                    $initial = strtoupper(substr($firstName, 0, 1));
                @endphp

                @if($companyLogo)
                    <img src="{{ \Illuminate\Support\Str::startsWith($companyLogo, 'data:') ? $companyLogo : asset('storage/' . $companyLogo) }}" alt="{{ $companyName }}" class="h-12 object-contain drop-shadow-md shrink-0">
                @else
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center shadow-lg shadow-primary-500/20 shrink-0">
                        <span class="text-white font-bold text-xl">{{ $initial }}</span>
                    </div>
                @endif
                <div class="text-left overflow-hidden">
                    <span class="text-xl font-bold text-slate-800 tracking-tight truncate block">{{ $firstName }}</span>
                    <span class="block text-[10px] text-primary-600 -mt-1 tracking-widest uppercase truncate">{{ $restName }}</span>
                </div>
            </a>
        </div>

        {{-- Login Card --}}
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-800">Selamat Datang</h1>
                <p class="text-sm text-slate-500 mt-1">Masuk ke panel admin untuk mengelola perusahaan Anda.</p>
            </div>

            {{-- Error Messages --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-xl">
                    @foreach ($errors->all() as $error)
                        <p class="text-sm text-red-600">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition text-sm"
                        placeholder="admin@sienative.co.id">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                    <input id="password" type="password" name="password" required
                        class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-500/20 transition text-sm"
                        placeholder="••••••••">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                        <span class="text-sm text-slate-600">Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full py-3.5 bg-gradient-to-r from-primary-600 to-primary-500 text-white font-semibold rounded-xl shadow-lg shadow-primary-600/20 hover:shadow-primary-500/40 hover:scale-[1.02] transition-all duration-300 text-sm">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>

        <p class="text-center text-xs text-slate-400 mt-6">&copy; {{ date('Y') }} {{ \App\Models\Setting::get('company_name', 'Sienative Digital Indonesia') }}</p>
    </div>
</body>
</html>
