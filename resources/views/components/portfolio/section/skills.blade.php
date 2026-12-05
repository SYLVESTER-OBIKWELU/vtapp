@php
    $groups = [
        ['icon' => 'bi-window', 'title' => 'Front-end engineering',
         'desc' => 'Accessible, performant interfaces and component systems.',
         'items' => [['bi-filetype-jsx', 'React'], ['bi-triangle', 'Next.js'], ['bi-filetype-js', 'Vue.js'], ['bi-lightning-charge', 'Livewire'], ['bi-filetype-html', 'HTML/CSS'], ['bi-wind', 'Tailwind CSS']]],
        ['icon' => 'bi-server', 'title' => 'Back-end & data',
         'desc' => 'APIs, business logic and relational data modelling.',
         'items' => [['bi-filetype-php', 'PHP'], ['bi-boxes', 'Laravel'], ['bi-hdd-stack', 'PostgreSQL'], ['bi-database', 'SQL']]],
        ['icon' => 'bi-phone', 'title' => 'Mobile, desktop & content',
         'desc' => 'Native mobile and desktop apps from one codebase, and managed content.',
         'items' => [['bi-phone', 'NativePHP (iOS & Android)'], ['bi-pc-display', 'NativePHP / Electron (desktop)'], ['bi-layout-text-window', 'CMS development'], ['bi-wordpress', 'WordPress']]],
        ['icon' => 'bi-bezier2', 'title' => 'Product design',
         'desc' => 'Research-led UX and production-ready interface design.',
         'items' => [['bi-bezier2', 'UI/UX design'], ['bi-diagram-2', 'Information architecture'], ['bi-phone', 'Responsive design']]],
        ['icon' => 'bi-diagram-3', 'title' => 'Architecture & infrastructure',
         'desc' => 'System design, reliable environments, deployments and version control.',
         'items' => [['bi-diagram-3', 'System architecture'], ['bi-hdd-network', 'Infrastructure engineering'], ['bi-cloud', 'Hostinger'], ['bi-git', 'Git']]],
        ['icon' => 'bi-cpu', 'title' => 'Modern workflow',
         'desc' => 'Faster, well-reviewed delivery with current tooling.',
         'items' => [['bi-cpu', 'AI-assisted development'], ['bi-check2-circle', 'Code review & QA'], ['bi-speedometer2', 'Performance optimisation']]],
    ];
@endphp

<section id="skills" class="relative overflow-hidden bg-ink text-white">
    <div class="pointer-events-none absolute -top-40 left-1/2 h-80 w-[60rem] -translate-x-1/2 rounded-full opacity-60"
        style="background: radial-gradient(closest-side, rgb(47 91 255 / .35), transparent)" aria-hidden="true"></div>

    <div class="container-site relative py-20 lg:py-28">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-end" data-reveal>
            <div class="lg:col-span-6">
                <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-medium text-white/70">
                    <span class="size-1.5 rounded-full bg-[#6d8bff]"></span> Skills
                </p>
                <h2 class="mt-5 text-3xl font-semibold tracking-tight sm:text-4xl lg:text-[2.75rem] lg:leading-[1.1]" style="text-wrap: balance">
                    Technical expertise across the full stack.
                </h2>
            </div>
            <p class="text-lg leading-relaxed text-white/65 lg:col-span-5 lg:col-start-8">
                The languages, frameworks and platforms I use in production, grouped by discipline.
            </p>
        </div>

        <div class="mt-14 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($groups as $i => $group)
                <article class="spotlight group rounded-xl border border-white/10 bg-white/[0.03] p-6 transition-colors duration-300 hover:border-white/25 hover:bg-white/[0.06]"
                    data-reveal style="--reveal-delay: {{ ($i % 3) * 0.06 }}s">
                    <div class="flex items-center gap-3">
                        <span class="flex size-10 items-center justify-center rounded-lg border border-white/15 bg-ink-2 text-lg text-[#8fa2ff]">
                            <i class="bi {{ $group['icon'] }}" aria-hidden="true"></i>
                        </span>
                        <h3 class="text-base font-semibold">{{ $group['title'] }}</h3>
                    </div>
                    <p class="mt-3 text-sm text-white/55">{{ $group['desc'] }}</p>
                    <ul class="mt-5 flex flex-wrap gap-2">
                        @foreach ($group['items'] as [$icon, $name])
                            <li class="inline-flex items-center gap-1.5 rounded-md border border-white/10 bg-white/5 px-2.5 py-1.5 text-xs font-medium text-white/85">
                                <i class="bi {{ $icon }} text-[#8fa2ff]" aria-hidden="true"></i>{{ $name }}
                            </li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
    </div>
</section>
