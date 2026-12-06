@php
    $services = [
        ['icon' => 'icon-code-square', 'title' => 'Web application development',
         'desc' => 'Custom platforms, portals and SaaS products built with Laravel, Next.js, Vue.js and Livewire.',
         'items' => ['Custom web applications', 'E-commerce solutions', 'API design & integration']],
        ['icon' => 'icon-phone', 'title' => 'Mobile & desktop apps',
         'desc' => 'Native iOS, Android and desktop apps built with NativePHP, sharing logic with your Laravel platform.',
         'items' => ['iOS & Android with NativePHP', 'Windows, macOS & Linux', 'Offline-capable, auto-updating']],
        ['icon' => 'icon-layout-text-window', 'title' => 'CMS & WordPress',
         'desc' => 'Custom themes, plugins and headless or bespoke CMS builds, including migration and optimisation.',
         'items' => ['Custom themes & plugins', 'Content migration', 'Editorial workflows']],
        ['icon' => 'icon-bezier2', 'title' => 'UI/UX design',
         'desc' => 'Research-led interface design, wireframing and prototyping that supports conversion and usability.',
         'items' => ['User research', 'Interactive prototypes', 'Design systems']],
        ['icon' => 'icon-search', 'title' => 'SEO & performance',
         'desc' => 'Technical SEO, Core Web Vitals optimisation and structured data to improve visibility and speed.',
         'items' => ['Technical SEO audits', 'Page speed optimisation', 'Monthly reporting']],
        ['icon' => 'icon-diagram-3', 'title' => 'System architecture & infrastructure',
         'desc' => 'Architecture for complex platforms, technical leadership, and the hosting, deployment and monitoring to run them.',
         'items' => ['System & API design', 'Deployment & monitoring', 'Security & maintenance']],
    ];
@endphp

<section id="services" class="section border-t border-line bg-surface">
    <div class="container-site">
        <div class="max-w-2xl" data-reveal>
            <p class="eyebrow">Services</p>
            <h2 class="h-section">How I can support your project.</h2>
            <p class="lead">Engagements range from focused, fixed-scope builds to ongoing technical partnership.</p>
        </div>

        <div class="mt-14 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $i => $service)
                <article class="card spotlight lift flex flex-col p-5 sm:p-7" data-reveal style="--reveal-delay: {{ ($i % 3) * 0.06 }}s">
                    <span class="icon-tile"><i class="icon {{ $service['icon'] }}" aria-hidden="true"></i></span>
                    <h3 class="mt-5 text-lg font-semibold text-fg">{{ $service['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $service['desc'] }}</p>
                    <ul class="mt-5 space-y-2 border-t border-line pt-5">
                        @foreach ($service['items'] as $item)
                            <li class="flex gap-2.5 text-sm text-fg"><i class="icon icon-check2 text-accent" aria-hidden="true"></i>{{ $item }}</li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>

        <div class="relative mt-14 overflow-hidden rounded-2xl bg-ink px-8 py-12 text-white sm:px-12" data-reveal>
            <div class="pointer-events-none absolute -right-20 -top-20 size-80 rounded-full"
                style="background: radial-gradient(closest-side, rgb(47 91 255 / .45), transparent)" aria-hidden="true"></div>
            <div class="relative flex flex-col items-start justify-between gap-8 md:flex-row md:items-center">
                <div>
                    <h3 class="text-2xl font-semibold tracking-tight sm:text-3xl">Have a project in mind?</h3>
                    <p class="mt-2 text-white/65">Share your requirements and I will respond with a recommended approach and estimate.</p>
                </div>
                <a href="#contact" class="btn shrink-0 bg-white px-6 py-3.5 text-[15px] text-[#0c0f17] hover:bg-white/90">
                    Start a conversation <i class="icon icon-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>
