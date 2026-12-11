<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="google-site-verification" content="30D5kYqiJ5vG6QxJSRQlivQLWN9t74phNRUwK2tEr9s" />

    {{-- Extraire les sections en variables pour le partial SEO --}}
    @php
        $section = fn (string $name) => html_entity_decode(trim($__env->yieldContent($name)), ENT_QUOTES);
        $title       = $section('title');
        $description = $section('description');
        $canonical   = $section('canonical') ?: null;
        $image       = $section('image') ?: null;
        $noindex     = $__env->hasSection('noindex');
    @endphp
    @include('partials.seo')

    <link rel="icon" type="image/webp" sizes="32x32" href="{{ asset('assets/icons/favicon-32.webp') }}">
    <link rel="icon" type="image/webp" sizes="192x192" href="{{ asset('assets/icons/favicon-192.webp') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/icons/apple-touch-icon.png') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @stack('preload')

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Permet au CSS de savoir que le JS est actif (animations, onglets) -->
    <script>document.documentElement.classList.add('js');</script>
    <script src="{{ asset('js/script.js') }}" defer></script>
    @stack('head')
        <!-- Google Analytics 4 - BINB Group -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-3WZEVY2P1W"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-3WZEVY2P1W');
    </script>
</head>
<body>
    @include('partials.icons')

    <a class="skip-link" href="#main">Aller au contenu</a>

    @include('partials.header')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.lightbox')

    @stack('scripts')
</body>
</html>