<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.site.head')

    <title>{{ config('app.name', 'VTAPP') }} — Web, Mobile &amp; SEO Agency</title>
    <meta name="description"
        content="VTAPP designs, builds and maintains websites, web applications and mobile apps for growing businesses, with search engine optimisation and technical support included." />
</head>

<body>
    @include('layouts.preloader')
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] btn btn-primary">Skip to content</a>

    {{ $slot }}

    @include('partials.site.scripts')
</body>

</html>
