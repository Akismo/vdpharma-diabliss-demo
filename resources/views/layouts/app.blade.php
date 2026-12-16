<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $defaultTitle = \App\Models\SiteSetting::get('meta_default_title', config('vdpharma.seo.default_title'));
        $defaultDescription = \App\Models\SiteSetting::get('meta_default_description', config('vdpharma.seo.default_description'));
        $pageTitle = trim($__env->yieldContent('title')) ?: ($title ?? $defaultTitle);
        $pageDescription = trim($__env->yieldContent('description')) ?: ($description ?? $defaultDescription);
        $pageImage = $ogImage ?? asset('images/products/diabliss-500g-front-800.webp');
        $canonical = $canonical ?? url()->current();
    @endphp

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($pageDescription), 300) }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta name="robots" content="@hasSection('robots')@yield('robots')@else{{ $robots ?? 'index, follow' }}@endif">
    <meta name="theme-color" content="#14285B">

    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:site_name" content="{{ $siteName ?? 'VD Pharma' }}">
    <meta property="og:locale" content="fr_CI">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($pageDescription), 300) }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $pageImage }}">
    <meta property="og:image:alt" content="{{ $ogImageAlt ?? 'Diabliss, distribué par Vert Distribution SARL.U à Abidjan' }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($pageDescription), 300) }}">
    <meta name="twitter:image" content="{{ $pageImage }}">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">
    <link rel="alternate" href="{{ url('/') }}" hreflang="fr-ci">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')

    @hasSection('schema')
        <script type="application/ld+json">@yield('schema')</script>
    @else
        <script type="application/ld+json">
            {!! json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => $companyName ?? 'Vert Distribution SARL.U',
                'alternateName' => $siteName ?? 'VD Pharma',
                'url' => url('/'),
                'email' => $contactEmail ?? null,
                'telephone' => $orderPhone ?? null,
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $companyAddress ?? null,
                    'addressLocality' => 'Abidjan',
                    'addressCountry' => 'CI',
                ],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
        </script>
    @endif
</head>
<body>
    <a class="skip-link" href="#contenu">Aller au contenu principal</a>

    @include('partials.header')

    <main id="contenu">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.whatsapp-float')

    @stack('scripts')
</body>
</html>
