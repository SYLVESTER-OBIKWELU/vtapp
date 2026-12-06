@php
    $experience = [
        [
            'title' => 'Founder & Lead System Architect',
            'org' => 'VTAPP Digital Agency',
            'period' => '2022 – Present',
            'desc' => 'Lead the architecture and delivery of every VTAPP engagement, from AI-assisted trading and fintech platforms to sports, e-commerce and content systems. Own system design, technical direction, code quality and infrastructure, and act as project lead and system architect for client platforms.',
            'tags' => ['System architecture', 'Laravel', 'React / Next.js', 'NativePHP', 'Infrastructure'],
        ],
        [
            'title' => 'Co-Founder & System Architect',
            'org' => 'TWEX: The Western Exim Service',
            'period' => 'Present',
            'desc' => 'Co-founded TWEX, a peer-to-peer currency exchange platform for cross-border money exchange across Africa. Own the platform architecture and technical direction: KYC onboarding, peer-to-peer matching, escrow and dispute resolution.',
            'tags' => ['Co-founder', 'System architecture', 'Fintech', 'P2P exchange', 'KYC'],
        ],
        [
            'title' => 'Frontend Lead',
            'org' => 'NetApps Technologies Limited',
            'period' => '2023 – Present',
            'desc' => 'Manage all of NetApps\' frontend applications: the netapps.ng fintech platform, the NetappsPAY merchant payment gateway and the KYC Insight verification and compliance dashboard, built with Next.js and React.',
            'tags' => ['Next.js', 'React', 'Fintech', 'Payments', 'KYC / AML'],
        ],
        [
            'title' => 'Senior Full-Stack Developer',
            'org' => 'Freelance & Contract',
            'period' => '2022 – 2025',
            'desc' => 'Delivered more than 30 web and application projects for clients in Nigeria and internationally, owning projects end to end: architecture, Laravel back ends, React and Vue.js front ends, deployment and support.',
            'tags' => ['PHP', 'Laravel', 'React', 'Vue.js', 'MySQL'],
        ],
    ];

    $education = [
        [
            'title' => 'B.Sc. Computer Science',
            'org' => 'University of Nigeria, Nsukka (UNN)',
            'period' => '2019 – 2024',
            'desc' => 'Software engineering, algorithms, data structures and web technologies, with several applied academic and personal projects.',
        ],
        [
            'title' => 'Software Developer Intern',
            'org' => 'NetApps Technologies Limited',
            'period' => '2023',
            'desc' => 'Joined the NetApps engineering team as an intern, building and maintaining PHP back-end features, React interfaces and WordPress sites before moving into the frontend lead role.',
            'tags' => ['PHP', 'React', 'WordPress'],
        ],
        [
            'title' => 'Continuous Professional Development',
            'org' => 'Self-directed engineering practice',
            'period' => 'Ongoing',
            'desc' => 'Ongoing specialisation in system architecture, Laravel and the PHP ecosystem, modern React and Next.js, NativePHP for desktop and mobile, AI integration and infrastructure engineering.',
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
            <div class="lg:col-span-7 lg:sticky lg:top-24 lg:self-start">
                <h3 class="flex items-center gap-2.5 text-sm font-semibold uppercase tracking-[0.12em] text-subtle" data-reveal>
                    <i class="icon icon-briefcase text-accent" aria-hidden="true"></i> Work experience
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
            <div class="lg:col-span-5 lg:sticky lg:top-24 lg:self-start">
                <h3 class="flex items-center gap-2.5 text-sm font-semibold uppercase tracking-[0.12em] text-subtle" data-reveal>
                    <i class="icon icon-mortarboard text-accent" aria-hidden="true"></i> Education &amp; training
                </h3>
                <div class="card mt-6 divide-y divide-line" data-reveal style="--reveal-delay:.08s">
                    @foreach ($education as $item)
                        <div class="p-6">
                            <p class="font-mono text-xs text-subtle">{{ $item['period'] }}</p>
                            <h4 class="mt-2 text-base font-semibold text-fg">{{ $item['title'] }}</h4>
                            <p class="text-sm font-medium text-accent">{{ $item['org'] }}</p>
                            <p class="mt-2 text-sm leading-relaxed text-muted">{{ $item['desc'] }}</p>
                            @if (!empty($item['tags']))
                                <ul class="mt-4 flex flex-wrap gap-1.5">
                                    @foreach ($item['tags'] as $tag)<li class="tag">{{ $tag }}</li>@endforeach
                                </ul>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
