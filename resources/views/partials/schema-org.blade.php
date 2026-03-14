@php
    $companyName = \App\Models\Setting::get('company_name', 'PT Sienative Digital Indonesia');
    $companyDesc = \App\Models\Setting::get('company_description', 'Konsultan IT & penyedia solusi SaaS ERP terpercaya untuk transformasi digital bisnis Indonesia.');
    $contactEmail = \App\Models\Setting::get('contact_email', 'hello@sienative.co.id');
    $contactPhone = \App\Models\Setting::get('contact_phone', '+62 812 3456 7890');
    $contactAddress = \App\Models\Setting::get('contact_address', 'Tangerang, Indonesia');
    $socialLinkedin = \App\Models\Setting::get('social_linkedin', '');
    $socialTwitter = \App\Models\Setting::get('social_twitter', '');
    $socialInstagram = \App\Models\Setting::get('social_instagram', '');
    $socialGithub = \App\Models\Setting::get('social_github', '');
    $socialYoutube = \App\Models\Setting::get('social_youtube', '');
    $sameAs = array_values(array_filter([$socialLinkedin, $socialTwitter, $socialInstagram, $socialGithub, $socialYoutube]));

    $orgSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $companyName,
        'alternateName' => 'Sienative',
        'url' => url('/'),
        'logo' => asset('img/logo.png'),
        'description' => $companyDesc,
        'email' => $contactEmail,
        'telephone' => $contactPhone,
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => $contactAddress,
            'addressCountry' => 'ID',
        ],
        'sameAs' => $sameAs,
    ];

    $bizSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => $companyName,
        'url' => url('/'),
        'logo' => asset('img/logo.png'),
        'description' => $companyDesc,
        'telephone' => $contactPhone,
        'email' => $contactEmail,
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => $contactAddress,
            'addressCountry' => 'ID',
        ],
        'openingHours' => 'Mo-Fr 09:00-18:00',
        'priceRange' => '$$',
        'areaServed' => [
            '@type' => 'Country',
            'name' => 'Indonesia',
        ],
        'serviceType' => ['IT Consulting', 'Software Development', 'ERP Solutions', 'POS Systems', 'Warehouse Management'],
    ];

    $webSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $companyName,
        'url' => url('/'),
        'inLanguage' => 'id-ID',
    ];
@endphp

<script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
<script type="application/ld+json">{!! json_encode($bizSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
<script type="application/ld+json">{!! json_encode($webSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}</script>
