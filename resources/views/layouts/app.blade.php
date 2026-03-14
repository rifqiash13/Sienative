<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Dynamic Title --}}
    <title>@yield('title', 'Sienative Digital Indonesia - IT Consultant & SaaS ERP Solutions')</title>

    {{-- Dynamic Meta Description --}}
    <meta name="description" content="@yield('meta-description', 'Sienative Digital Indonesia - IT Consultant & SaaS ERP Solutions. Solusi digital terpercaya untuk transformasi bisnis Anda.')">
    <meta name="keywords" content="@yield('meta-keywords', 'IT Consultant, SaaS, ERP, POS, Warehouse Management, Sienative Digital Indonesia, software development, transformasi digital')">
    <meta name="author" content="PT Sienative Digital Indonesia">
    <meta name="robots" content="@yield('meta-robots', 'index, follow')">

    {{-- Canonical URL --}}
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Open Graph / Facebook --}}
    <meta property="og:type" content="@yield('og-type', 'website')">
    <meta property="og:url" content="@yield('og-url', url()->current())">
    <meta property="og:title" content="@yield('og-title', 'Sienative Digital Indonesia - IT Consultant & SaaS ERP Solutions')">
    <meta property="og:description" content="@yield('og-description', 'Solusi digital terpercaya untuk transformasi bisnis Anda. IT Consulting, ERP, POS, Warehouse Management.')">
    <meta property="og:image" content="@yield('og-image', asset('img/og-default.png'))">
    <meta property="og:site_name" content="Sienative Digital Indonesia">
    <meta property="og:locale" content="id_ID">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og-title', 'Sienative Digital Indonesia - IT Consultant & SaaS ERP Solutions')">
    <meta name="twitter:description" content="@yield('og-description', 'Solusi digital terpercaya untuk transformasi bisnis Anda. IT Consulting, ERP, POS, Warehouse Management.')">
    <meta name="twitter:image" content="@yield('og-image', asset('img/og-default.png'))">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('favicon.ico') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- JSON-LD Structured Data --}}
    @include('partials.schema-org')
    @stack('schema')
</head>
<body class="bg-white text-slate-800 antialiased font-sans">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.whatsapp-button')

    @stack('scripts')
</body>
</html>
