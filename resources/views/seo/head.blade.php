@php
    $seoService = app(\App\Services\SeoService::class);
    $seoCfg = $seoService->getSettings();
    $metaTitle = $seo['title'] ?? $seoCfg['seo_home_title'];
    $metaDesc = $seo['description'] ?? $seoCfg['seo_home_description'];
    $metaKeywords = $seo['keywords'] ?? $seoCfg['seo_home_keywords'];
    $canonical = $seo['canonical'] ?? url()->current();
    $ogImage = $seo['og_image'] ?? $seoService->absoluteAssetUrl($seoCfg['seo_default_og_image']);
    $schemas = $seo['schemas'] ?? $seoService->buildGlobalSchemas();
@endphp

<meta name="description" content="{{ $metaDesc }}">
<meta name="keywords" content="{{ $metaKeywords }}">
<link rel="canonical" href="{{ $canonical }}">

<meta property="og:type" content="{{ $seo['og_type'] ?? 'website' }}">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDesc }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImage }}">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDesc }}">
<meta name="twitter:image" content="{{ $ogImage }}">

@if(! empty($seoCfg['seo_google_verification']))
    <meta name="google-site-verification" content="{{ $seoCfg['seo_google_verification'] }}">
@endif
@if(! empty($seoCfg['seo_bing_verification']))
    <meta name="msvalidate.01" content="{{ $seoCfg['seo_bing_verification'] }}">
@endif
@if(! empty($seoCfg['seo_facebook_domain_verification']))
    <meta name="facebook-domain-verification" content="{{ $seoCfg['seo_facebook_domain_verification'] }}">
@endif

@foreach($schemas as $schema)
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endforeach

@if(! empty($seoCfg['seo_ga4_id']))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $seoCfg['seo_ga4_id'] }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ $seoCfg['seo_ga4_id'] }}');
    </script>
@endif

@if(! empty($seoCfg['seo_fb_pixel_id']))
    <script>
        !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '{{ $seoCfg['seo_fb_pixel_id'] }}');
        fbq('track', 'PageView');
    </script>
@endif
