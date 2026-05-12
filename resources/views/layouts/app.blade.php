<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @php
        $companyName = \App\Models\Setting::get('company_name', 'Sienative Digital Indonesia');
        $companyLogo = \App\Models\Setting::get('company_logo');
        $companyLogoUrl = $companyLogo ? \App\Helpers\ImageHelper::getImageUrl($companyLogo) : asset('SDI.png');
        $metaDesc = \App\Models\Setting::get('company_description', 'Sienative Digital Indonesia - Solusi IT Consulting dan SaaS ERP Solutions untuk pertumbuhan bisnis Anda.');
    @endphp

    {{-- SEO Dasar --}}
    <title>@yield('title', $companyName)</title>
    <meta name="description" content="@yield('meta-description', $metaDesc)">
    <meta name="keywords" content="@yield('meta-keywords', 'IT Consultant, SaaS ERP, Software Development Indonesia, Sienative')">
    <meta name="author" content="{{ $companyName }}">

    {{-- Favicon & Apple Touch Icon --}}
    <link rel="icon" type="image/png" href="{{ $companyLogoUrl }}">
    <link rel="apple-touch-icon" href="{{ $companyLogoUrl }}">
    <link rel="shortcut icon" href="{{ $companyLogoUrl }}">

    {{-- Canonical URL --}}
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Open Graph (Facebook/WhatsApp) --}}
    <meta property="og:type" content="@yield('og-type', 'website')">
    <meta property="og:url" content="@yield('og-url', url()->current())">
    <meta property="og:title" content="@yield('og-title', $companyName)">
    <meta property="og:description" content="@yield('og-description', $metaDesc)">
    <meta property="og:image" content="@yield('og-image', $companyLogoUrl)">
    <meta property="og:site_name" content="{{ $companyName }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og-title', $companyName)">
    <meta name="twitter:description" content="@yield('og-description', $metaDesc)">
    <meta name="twitter:image" content="@yield('og-image', $companyLogoUrl)">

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
