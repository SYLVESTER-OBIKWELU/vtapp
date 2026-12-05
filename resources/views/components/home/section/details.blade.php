@php
    $stats = [
        ['value' => 50, 'suffix' => '+', 'label' => 'Projects delivered'],
        ['value' => 30, 'suffix' => '+', 'label' => 'Clients served'],
        ['value' => 4, 'suffix' => '+', 'label' => 'Years in operation'],
        ['value' => 24, 'suffix' => 'h', 'prefix' => '<', 'label' => 'Enquiry response time'],
    ];

    $steps = [
        [
            'icon' => 'bi-compass',
            'title' => 'Discovery & scoping',
            'desc' => 'We review your objectives, audience, competitors and technical constraints, then agree scope, budget and milestones in writing.',
            'items' => ['Requirements workshop', 'Competitor & keyword research', 'Technical architecture', 'Fixed-scope proposal'],
            'time' => 'Week 1',
        ],
        [
            'icon' => 'bi-vector-pen',
            'title' => 'Design & prototyping',
            'desc' => 'Wireframes and high-fidelity designs are produced in Figma and approved with you before development begins.',
            'items' => ['Information architecture', 'Mobile-first UI design', 'Clickable prototype', 'Structured review rounds'],
            'time' => 'Weeks 1–3',
        ],
        [
            'icon' => 'bi-code-slash',
            'title' => 'Development & QA',
            'desc' => 'We build in short iterations with regular demonstrations, so progress is visible and feedback is incorporated early.',
            'items' => ['Iterative sprints', 'On-page SEO & structured data', 'Cross-device testing', 'Weekly progress reports'],
            'time' => 'Weeks 2–10',
        ],
        [
            'icon' => 'bi-rocket-takeoff',
            'title' => 'Launch & support',
            'desc' => 'We manage deployment, DNS and SSL, then provide maintenance, monitoring and reporting after go-live.',
            'items' => ['Production deployment', 'Uptime & security monitoring', 'Backups & updates', 'Monthly SEO reports'],
            'time' => 'Ongoing',
        ],
    ];
@endphp

<section id="process" class="relative overflow-hidden bg-ink text-white">
    <div class="pointer-events-none absolute -top-40 left-1/2 h-80 w-[60rem] -translate-x-1/2 rounded-full opacity-60"
        style="background: radial-gradient(closest-side, rgb(47 91 255 / .35), transparent)" aria-hidden="true"></div>

    <div class="container-site relative py-20 lg:py-28">
        {{-- Stats --}}
        <div class="grid grid-cols-2 gap-px overflow-hidden rounded-xl border border-white/10 bg-white/10 lg:grid-cols-4" data-reveal>
            @foreach ($stats as $stat)
                <div class="bg-ink/95 px-6 py-7">
                    <p class="text-4xl font-semibold tracking-tight lg:text-5xl"
                        data-count="{{ $stat['value'] }}" data-suffix="{{ $stat['suffix'] }}" data-prefix="{{ $stat['prefix'] ?? '' }}">
                        {{ ($stat['prefix'] ?? '') . $stat['value'] . $stat['suffix'] }}
                    </p>
                    <p class="mt-2 text-sm text-white/60">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-20 max-w-2xl lg:mt-28" data-reveal>
            <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-medium text-white/70">
                <span class="size-1.5 rounded-full bg-[#6d8bff]"></span> Process
            </p>
            <h2 class="mt-5 text-3xl font-semibold tracking-tight sm:text-4xl lg:text-[2.75rem] lg:leading-[1.1]" style="text-wrap: balance">
                A structured delivery process with clear milestones.
            </h2>
            <p class="mt-4 text-lg leading-relaxed text-white/65">
                Every engagement follows four defined phases, so you always know what is being delivered, when, and
                what input is needed from your side.
            </p>
        </div>

        <ol class="relative mt-14 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            {{-- connecting line --}}
            <span class="pointer-events-none absolute left-0 right-0 top-[2.15rem] hidden h-px bg-gradient-to-r from-transparent via-white/20 to-transparent lg:block" aria-hidden="true"></span>

            @foreach ($steps as $i => $step)
                <li class="group relative rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-colors duration-300 hover:border-white/25 hover:bg-white/[0.06]"
                    data-reveal style="--reveal-delay: {{ $i * 0.08 }}s">
                    <div class="flex items-center justify-between">
                        <span class="relative flex size-11 items-center justify-center rounded-lg border border-white/15 bg-ink-2 text-lg text-[#8fa2ff] transition-colors group-hover:border-[#6d8bff]/60">
                            <i class="bi {{ $step['icon'] }}" aria-hidden="true"></i>
                        </span>
                        <span class="font-mono text-xs text-white/40">{{ sprintf('%02d', $i + 1) }} · {{ $step['time'] }}</span>
                    </div>
                    <h3 class="mt-6 text-lg font-semibold">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-white/60">{{ $step['desc'] }}</p>
                    <ul class="mt-5 space-y-2 border-t border-white/10 pt-5">
                        @foreach ($step['items'] as $item)
                            <li class="flex gap-2.5 text-sm text-white/80">
                                <i class="bi bi-check2 text-[#8fa2ff]" aria-hidden="true"></i>{{ $item }}
                            </li>
                        @endforeach
                    </ul>
                </li>
            @endforeach
        </ol>
    </div>
</section>
