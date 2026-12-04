@if (!defined('WPSEO_VERSION'))
    @if ($seo['canonical'])
        <link rel="canonical" href="{{ $seo['canonical'] }}">
    @endif

    <meta name="description" content="{{ $seo['description'] }}">
    <meta property="og:locale" content="{{ str_replace('-', '_', get_bloginfo('language')) }}">
    <meta property="og:type" content="{{ $seo['type'] }}">
    <meta property="og:title" content="{{ $seo['title'] }}">
    <meta property="og:description" content="{{ $seo['description'] }}">
    <meta property="og:url" content="{{ $seo['canonical'] ?? home_url('/') }}">
    <meta property="og:site_name" content="{{ get_bloginfo('name') }}">
    <meta property="og:image" content="{{ $seo['image']['url'] }}">
    <meta property="og:image:width" content="{{ $seo['image']['width'] }}">
    <meta property="og:image:height" content="{{ $seo['image']['height'] }}">
    <meta property="og:image:alt" content="{{ $seo['image']['alt'] }}">
    <meta name="twitter:card" content="{{ $seo['image'] ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title" content="{{ $seo['title'] }}">
    <meta name="twitter:description" content="{{ $seo['description'] }}">
    <meta name="twitter:image" content="{{ $seo['image']['url'] }}">
    <meta name="twitter:image:alt" content="{{ $seo['image']['alt'] }}">

    <script type="application/ld+json">{!! $seo['structuredData'] !!}</script>
@endif
