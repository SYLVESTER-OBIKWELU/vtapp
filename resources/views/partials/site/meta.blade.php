{{--
    SEO & social meta.
    @include('partials.site.meta', [
        'title' => ..., 'description' => ..., 'image' => asset(...), 'imageAlt' => ...,
        'type' => 'website'|'profile', 'schema' => [...JSON-LD...],
    ])
--}}
@php
    $siteName = 'VTAPP';
    $url = rtrim(config('app.url'), '/') . (request()->path() === '/' ? '/' : '/' . request()->path());
    $image = $image ?? asset('og/vtapp.jpg');
    $imageAlt = $imageAlt ?? 'VTAPP: we design and engineer digital products that move your business forward.';
    $type = $type ?? 'website';
@endphp

<title>{{ $title }}</title>
<meta name="description" content="{{ $description }}" />
<meta name="robots" content="index, follow, max-image-preview:large" />
<link rel="canonical" href="{{ $url }}" />
<meta name="author" content="Virtual Tech Applications (VTAPP)" />
<meta name="theme-color" content="#070b24" />
<meta name="format-detection" content="telephone=no" />

{{-- Open Graph --}}
<meta property="og:type" content="{{ $type }}" />
<meta property="og:site_name" content="{{ $siteName }}" />
<meta property="og:locale" content="en_NG" />
<meta property="og:url" content="{{ $url }}" />
<meta property="og:title" content="{{ $ogTitle ?? $title }}" />
<meta property="og:description" content="{{ $description }}" />
<meta property="og:image" content="{{ $image }}" />
<meta property="og:image:secure_url" content="{{ $image }}" />
<meta property="og:image:type" content="image/jpeg" />
<meta property="og:image:width" content="1200" />
<meta property="og:image:height" content="630" />
<meta property="og:image:alt" content="{{ $imageAlt }}" />
@if ($type === 'profile')
    <meta property="profile:first_name" content="Sylvester" />
    <meta property="profile:last_name" content="Obikwelu" />
@endif

{{-- Twitter / X --}}
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="{{ $ogTitle ?? $title }}" />
<meta name="twitter:description" content="{{ $description }}" />
<meta name="twitter:image" content="{{ $image }}" />
<meta name="twitter:image:alt" content="{{ $imageAlt }}" />
@isset($twitter)
    <meta name="twitter:creator" content="{{ $twitter }}" />
@endisset

@isset($schema)
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endisset
