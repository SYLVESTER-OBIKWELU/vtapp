<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.site.head')

    @include('partials.site.meta', [
        'title' => 'Sylvester Obikwelu | Full-Stack Engineer & Founder of VTAPP',
        'description' => 'Sylvester Obikwelu is a full-stack engineer and the founder of VTAPP, building web applications, desktop software and content platforms with Laravel, Next.js, Vue.js and PostgreSQL. Based in Awka and Abuja, Nigeria.',
        'image' => asset('og/sylvester-obikwelu.jpg'),
        'imageAlt' => 'Sylvester Obikwelu, full-stack engineer and founder of VTAPP',
        'type' => 'profile',
        'twitter' => '@Donvestar',
        'schema' => [
            '@context' => 'https://schema.org',
            '@type' => 'ProfilePage',
            'url' => route('portfolio'),
            'mainEntity' => [
                '@type' => 'Person',
                'name' => 'Sylvester Obikwelu',
                'jobTitle' => 'Full-Stack Engineer & Founder',
                'url' => route('portfolio'),
                'image' => asset('portfolio/img/Portfolio_zoom.jpg'),
                'email' => 'mailto:theopensly@gmail.com',
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Awka', 'addressCountry' => 'NG'],
                'worksFor' => ['@type' => 'Organization', 'name' => 'VTAPP', 'url' => url('/')],
                'alumniOf' => ['@type' => 'CollegeOrUniversity', 'name' => 'Nnamdi Azikiwe University'],
                'knowsAbout' => ['PHP', 'Laravel', 'React', 'Next.js', 'Vue.js', 'Livewire', 'PostgreSQL', 'NativePHP', 'Electron', 'WordPress', 'UI/UX design', 'Infrastructure engineering'],
                'sameAs' => [
                    'https://www.linkedin.com/in/sylvester-obikwelu-997aa9241/',
                    'https://github.com/SYLVESTER-OBIKWELU',
                    'https://x.com/Donvestar',
                    'https://www.instagram.com/iam_donvest/',
                    'https://web.facebook.com/DONVESTER1',
                ],
            ],
        ],
    ])
</head>

<body>
    @include('layouts.preloader')

    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] btn btn-primary">Skip to content</a>

    @yield('content')

    @include('partials.site.scripts')
</body>

</html>
