<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.site.head')

    <title>Sylvester Obikwelu — Full-Stack Engineer &amp; Founder, VTAPP</title>
    <meta name="description"
        content="Sylvester Obikwelu is a full-stack engineer and the founder of VTAPP, delivering web applications, desktop and mobile software, CMS platforms and infrastructure for growing businesses." />
</head>

<body>
    @include('layouts.preloader')

    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] btn btn-primary">Skip to content</a>

    @yield('content')

    @include('partials.site.scripts')
</body>

</html>
