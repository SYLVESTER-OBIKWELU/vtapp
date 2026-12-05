<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.site.head')

    @include('partials.site.meta', [
        'title' => 'VTAPP | Web Development, App Development & SEO Agency in Nigeria',
        'ogTitle' => 'VTAPP: Digital products that move your business forward',
        'description' => 'VTAPP designs, builds and maintains websites, web applications, desktop and mobile apps for growing businesses, with search engine optimisation and technical support included. Based in Awka and Abuja, Nigeria.',
        'image' => asset('og/vtapp.jpg'),
        'imageAlt' => 'VTAPP: we design and engineer digital products that move your business forward.',
        'schema' => [
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            '@id' => url('/') . '#organization',
            'name' => 'VTAPP',
            'legalName' => 'Virtual Tech Applications',
            'url' => url('/'),
            'logo' => asset('home/img/logo_vtapp.png'),
            'image' => asset('og/vtapp.jpg'),
            'description' => 'Digital product agency providing website development, web and desktop applications, UI/UX design, search engine optimisation, CMS implementation and maintenance.',
            'email' => 'hello@vtapp.com.ng',
            'telephone' => '+2347018508896',
            'priceRange' => '$$',
            'areaServed' => ['@type' => 'Country', 'name' => 'Nigeria'],
            'address' => [
                ['@type' => 'PostalAddress', 'addressLocality' => 'Awka', 'addressRegion' => 'Anambra', 'postalCode' => '420102', 'addressCountry' => 'NG'],
                ['@type' => 'PostalAddress', 'addressLocality' => 'Abuja', 'addressRegion' => 'FCT', 'addressCountry' => 'NG'],
            ],
            'openingHours' => 'Mo-Sa 09:00-18:00',
            'founder' => ['@type' => 'Person', 'name' => 'Sylvester Obikwelu', 'url' => route('portfolio')],
            'knowsAbout' => ['Web development', 'Laravel', 'Next.js', 'React', 'Vue.js', 'UI/UX design', 'Search engine optimisation', 'WordPress', 'Infrastructure engineering'],
        ],
    ])
</head>

<body>
    @include('layouts.preloader')
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] btn btn-primary">Skip to content</a>

    {{ $slot }}

    @include('partials.site.scripts')
</body>

</html>
