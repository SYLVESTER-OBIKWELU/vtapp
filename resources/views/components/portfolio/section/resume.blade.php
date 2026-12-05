@php
    $experience = [
        [
            'title' => 'Founder & Lead Engineer',
            'org' => 'VTAPP Digital Agency',
            'period' => '2022 – Present',
            'desc' => 'Founded and lead a digital agency delivering web development, desktop and mobile applications, SEO, CMS solutions and managed maintenance. Responsible for client engagement, technical architecture and end-to-end delivery.',
            'tags' => ['Laravel', 'Next.js', 'Vue.js', 'Livewire', 'PostgreSQL'],
        ],
        [
            'title' => 'Full-Stack Developer',
            'org' => 'Freelance & Contract',
            'period' => '2020 – 2022',
            'desc' => 'Delivered more than 30 web and application projects for clients in Nigeria and internationally, specialising in Laravel back ends and React and Vue.js front ends.',
            'tags' => ['PHP', 'Laravel', 'React', 'Vue.js'],
        ],
        [
            'title' => 'Junior Developer & Designer',
            'org' => 'Independent & Community Projects',
            'period' => '2019 – 2020',
            'desc' => 'Built a foundation in web engineering through independent study, open-source contributions and community technology projects, focusing on HTML/CSS, JavaScript, PHP and WordPress.',
            'tags' => ['HTML/CSS', 'JavaScript', 'PHP', 'WordPress'],
        ],
    ];

    $education = [
        [
            'title' => 'B.Sc. Computer Science',
            'org' => 'Nnamdi Azikiwe University, Awka',
            'period' => '2017 – 2022',
            'desc' => 'Coursework in software engineering, algorithms, data structures and web technologies, with several applied academic and personal projects.',
        ],
        [
            'title' => 'Full-Stack Web Development',
            'org' => 'Independent study & online programmes',
            'period' => '2019 – 2021',
            'desc' => 'Structured self-directed training in modern web engineering, covering PHP, Laravel, JavaScript, React and Vue.js.',
        ],
        [
            'title' => 'Mobile Application Development',
            'org' => 'Flutter & React Native courses',
            'period' => '2021 – 2022',
            'desc' => 'Specialist training in cross-platform application development, covering state management, API integration and release management.',
        ],
    ];
@endphp

<section id="experience" class="section border-t border-line bg-surface">
    <div class="container-site">
        <div class="max-w-2xl" data-reveal>
            <p class="eyebrow">Experience</p>
            <h2 class="h-section">Professional background.</h2>
            <p class="lead">Roles, responsibilities and training that shape how I deliver projects today.</p>
        </div>

        <div class="mt-14 grid gap-12 lg:grid-cols-12">
            {{-- Experience --}}
            <div class="lg:col-span-7">
                <h3 class="flex items-center gap-2.5 text-sm font-semibold uppercase tracking-[0.12em] text-subtle" data-reveal>
                    <i class="bi bi-briefcase text-accent" aria-hidden="true"></i> Work experience
                </h3>
                <ol class="relative mt-6 space-y-5 border-l border-line-strong pl-8">
                    @foreach ($experience as $i => $item)
                        <li class="relative" data-reveal style="--reveal-delay: {{ $i * 0.06 }}s">
                            <span class="absolute -left-[2.35rem] top-7 flex size-3 items-center justify-center rounded-full bg-accent ring-4 ring-surface {{ $i === 0 ? 'pulse-dot' : '' }}" aria-hidden="true"></span>
                            <article class="card spotlight lift p-6">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <h4 class="text-lg font-semibold text-fg">{{ $item['title'] }}</h4>
                                    <span class="rounded-full border border-line bg-surface px-2.5 py-0.5 font-mono text-xs text-muted">{{ $item['period'] }}</span>
                                </div>
                                <p class="mt-1 text-sm font-medium text-accent">{{ $item['org'] }}</p>
                                <p class="mt-3 text-sm leading-relaxed text-muted">{{ $item['desc'] }}</p>
                                <ul class="mt-4 flex flex-wrap gap-1.5">
                                    @foreach ($item['tags'] as $tag)<li class="tag">{{ $tag }}</li>@endforeach
                                </ul>
                            </article>
                        </li>
                    @endforeach
                </ol>
            </div>

            {{-- Education --}}
            <div class="lg:col-span-5">
                <h3 class="flex items-center gap-2.5 text-sm font-semibold uppercase tracking-[0.12em] text-subtle" data-reveal>
                    <i class="bi bi-mortarboard text-accent" aria-hidden="true"></i> Education &amp; training
                </h3>
                <div class="card mt-6 divide-y divide-line" data-reveal style="--reveal-delay:.08s">
                    @foreach ($education as $item)
                        <div class="p-6">
                            <p class="font-mono text-xs text-subtle">{{ $item['period'] }}</p>
                            <h4 class="mt-2 text-base font-semibold text-fg">{{ $item['title'] }}</h4>
                            <p class="text-sm font-medium text-accent">{{ $item['org'] }}</p>
                            <p class="mt-2 text-sm leading-relaxed text-muted">{{ $item['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
