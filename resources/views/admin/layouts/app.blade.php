<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sienative Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- Favicon --}}
    @php
        $companyLogo = \App\Models\Setting::get('company_logo');
        $companyLogoUrl = $companyLogo ? \App\Helpers\ImageHelper::getImageUrl($companyLogo) : asset('SDI.png');
    @endphp
    <link rel="icon" type="image/png" href="{{ $companyLogoUrl }}">
    <link rel="apple-touch-icon" href="{{ $companyLogoUrl }}">
    <link rel="shortcut icon" href="{{ $companyLogoUrl }}">

    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-100 font-sans antialiased overflow-x-hidden">
    <div class="min-h-screen flex overflow-x-hidden">

        {{-- Sidebar --}}
        @include('admin.partials.sidebar')

        {{-- Main Content --}}
        <div class="flex-1 lg:ml-64 overflow-x-hidden">
            {{-- Topbar --}}
            <header class="sticky top-0 z-30 bg-white/80 backdrop-blur-lg border-b border-slate-200/80">
                <div class="flex items-center justify-between px-4 sm:px-6 lg:px-8 h-16">
                    {{-- Mobile menu toggle --}}
                    <button id="sidebar-toggle" class="lg:hidden p-2 -ml-2 text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    {{-- Page Title --}}
                    <div class="hidden lg:block">
                        <h1 class="text-lg font-bold text-slate-800">@yield('page-title', 'Dashboard')</h1>
                    </div>

                    {{-- Right side --}}
                    <div class="flex items-center gap-3">
                        {{-- Notifications indicator --}}
                        @php $unreadCount = \App\Models\ContactMessage::unread()->count(); @endphp
                        <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}" class="relative p-2 text-slate-500 hover:text-primary-600 hover:bg-primary-50 rounded-lg transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            @if($unreadCount > 0)
                                <span class="absolute -top-0.5 -right-0.5 w-5 h-5 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                            @endif
                        </a>

                        {{-- User dropdown --}}
                        <div class="flex items-center gap-3 pl-3 border-l border-slate-200">
                            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center">
                                <span class="text-sm font-bold text-white">{{ Auth::user()->initials() }}</span>
                            </div>
                            <div class="hidden sm:block">
                                <p class="text-sm font-semibold text-slate-700 leading-tight">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-slate-400">{{ ucfirst(Auth::user()->role) }}</p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition" title="Logout">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="mx-4 sm:mx-6 lg:mx-8 mt-4">
                    <div class="bg-accent-50 border border-accent-200 text-accent-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            {{-- Page Content --}}
            <main class="p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Sidebar toggle script --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggle = document.getElementById('sidebar-toggle');
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            if (toggle && sidebar) {
                toggle.addEventListener('click', () => {
                    sidebar.classList.toggle('-translate-x-full');
                    overlay.classList.toggle('hidden');
                });
            }

            if (overlay) {
                overlay.addEventListener('click', () => {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                });
            }

            // Rupiah Auto Formatter Feature
            const rupiahInputs = document.querySelectorAll('.rupiah-input');
            
            function formatRupiah(numberStr) {
                let numberString = numberStr.replace(/[^,\d]/g, '').toString(),
                    split = numberString.split(','),
                    sisa = split[0].length % 3,
                    rupiah = split[0].substr(0, sisa),
                    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                if (ribuan) {
                    let separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
                return rupiah;
            }

            rupiahInputs.forEach(input => {
                if (input.value) {
                    input.value = formatRupiah(input.value);
                }

                input.addEventListener('input', function(e) {
                    let value = this.value.replace(/[^0-9]/g, '');
                    this.value = value ? formatRupiah(value) : '';
                });

                const form = input.closest('form');
                if (form) {
                    form.addEventListener('submit', function() {
                        const rawValue = input.value.replace(/[^0-9]/g, '');
                        const hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = input.name;
                        hiddenInput.value = rawValue;
                        form.appendChild(hiddenInput);
                        input.name = ''; 
                    });
                }
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>
