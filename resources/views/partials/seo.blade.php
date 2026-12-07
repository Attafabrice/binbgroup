@php
    $brand = config('company.name');

    $seoTitle = ($title ?? '') !== ''
        ? (Str::contains(Str::lower($title), Str::lower($brand)) ? $title : $title.' | '.$brand)
        : $brand.' — Construction, BTP et informatique à Abidjan';

    $seoDesc  = Str::limit(
        ($description ?? '') ?: 'Entreprise ivoirienne de construction, travaux publics, maintenance informatique et services aux entreprises, basée à Abidjan.',
        160, '…', true
    );
    $seoUrl   = ($canonical ?? null) ?: url()->current();
    $seoImage = ($image ?? null) ?: asset('assets/images/og-default.jpg');
    $indexable = app()->environment('production') && ! ($noindex ?? false);

    $schema = [
        '@context' => 'https://schema.org',
        '@type'    => 'Organization',
        'name'     => $brand,
        'url'      => url('/'),
        'logo'     => asset('assets/icons/favicon-192.webp'),
        'email'    => config('company.email'),
        'telephone'=> config('company.phone'),
        'address'  => array_filter([
            '@type'           => 'PostalAddress',
            'streetAddress'   => config('company.address'),
            'addressLocality' => 'Abidjan',
            'addressCountry'  => 'CI',
        ]),
        // 'sameAs' => [config('company.facebook'), config('company.linkedin')],
    ];
@endphp
<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDesc }}">
<link rel="canonical" href="{{ $seoUrl }}">
<meta name="robots" content="{{ $indexable ? 'index, follow, max-image-preview:large' : 'noindex, nofollow' }}">
<meta name="theme-color" content="#0b5a9e">

<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $brand }}">
<meta property="og:locale" content="fr_CI">
<meta property="og:title" content="{{ $seoTitle }}">
<meta property="og:description" content="{{ $seoDesc }}">
<meta property="og:url" content="{{ $seoUrl }}">
<meta property="og:image" content="{{ $seoImage }}">
<meta property="og:image:alt" content="{{ $seoTitle }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">

<meta name="twitter:title" content="{{ $seoTitle }}">
<meta name="twitter:description" content="{{ $seoDesc }}">
<meta name="twitter:image" content="{{ $seoImage }}">
<meta name="twitter:card" content="summary_large_image">

<script type="application/ld+json">
{!! json_encode(array_filter($schema), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}
</script>