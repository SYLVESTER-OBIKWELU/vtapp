<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.site.head')

    @include('partials.site.meta', [
        'title' => 'Sylvester Obikwelu | Senior Full-Stack Engineer & System Architect',
        'description' => 'Sylvester Obikwelu is a senior full-stack engineer and system architect with five years of experience and the founder of VTAPP, building web platforms, fintech and AI systems, and mobile and desktop apps with Laravel, Next.js, NativePHP and PostgreSQL.',
        'image' => asset('og/sylvester-obikwelu.jpg'),
        'imageAlt' => 'Sylvester Obikwelu, senior full-stack engineer and system architect',
        'type' => 'profile',
        'twitter' => '@Donvestar',
        'schema' => [
            '@context' => 'https://schema.org',
            '@type' => 'ProfilePage',
            'url' => route('portfolio'),
            'mainEntity' => [
                '@type' => 'Person',
                'name' => 'Sylvester Obikwelu',
                'jobTitle' => 'Senior Full-Stack Engineer & System Architect',
                'url' => route('portfolio'),
                'image' => asset('portfolio/img/Portfolio_zoom.jpg'),
                'email' => 'mailto:theopensly@gmail.com',
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Awka', 'addressCountry' => 'NG'],
                'worksFor' => ['@type' => 'Organization', 'name' => 'VTAPP', 'url' => url('/')],
                'alumniOf' => ['@type' => 'CollegeOrUniversity', 'name' => 'University of Nigeria, Nsukka', 'alternateName' => 'UNN'],
                'knowsAbout' => ['System architecture', 'PHP', 'Laravel', 'React', 'Next.js', 'Vue.js', 'Livewire', 'PostgreSQL', 'NativePHP', 'Electron', 'WordPress', 'UI/UX design', 'Infrastructure engineering'],
                'sameAs' => [
                    'https://www.linkedin.com/in/sylvester-obikwelu-997aa9241/',
                    'https://github.com/SYLVESTER-OBIKWELU',
                    'https://gitlab.com/SYLVESTER-OBIKWELU',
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
