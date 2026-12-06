@php
    $bars = [38, 52, 44, 61, 57, 70, 64, 78, 72, 86, 81, 94];
@endphp

<section id="top" class="relative isolate -mt-16 overflow-hidden bg-ink pt-16 text-white">
    {{-- Background: brand photograph under a navy overlay --}}
    <img src="{{ asset('home/img/hero-bg-2-1600.jpg') }}" alt="" aria-hidden="true" fetchpriority="high" decoding="async"
        class="pointer-events-none absolute inset-0 -z-10 size-full object-cover opacity-[0.14] grayscale">
    <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true"
        style="background:
            radial-gradient(60rem 36rem at 85% 30%, rgb(47 91 255 / .28), transparent 60%),
            linear-gradient(180deg, rgb(7 11 36 / .55) 0%, rgb(7 11 36 / .85) 70%, #070b24 100%);"></div>

    <div class="container-site grid items-center gap-12 pb-16 pt-10 sm:gap-16 sm:pb-24 sm:pt-20 lg:grid-cols-12 lg:gap-10 lg:pb-32 lg:pt-24">
        {{-- Copy --}}
        <div class="lg:col-span-6">
            <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.06] px-3 py-1 text-xs font-medium text-white/80" data-reveal>
                <span class="pulse-dot size-1.5 rounded-full bg-emerald-400"></span> Digital product agency · Awka / Abuja, Nigeria
            </p>

            <h1 class="mt-6 text-[2.15rem] font-semibold leading-[1.08] tracking-[-0.03em] text-white sm:text-[3.4rem] xl:text-[3.6rem]"
                style="text-wrap: balance; --reveal-delay:.05s" data-reveal>
                We design and engineer <span class="mark-underline !text-[#8fa2ff]">digital products</span> that move your business forward.
            </h1>

            <p class="mt-5 max-w-xl text-base leading-relaxed text-white/70 sm:mt-6 sm:text-lg" style="text-wrap: pretty; --reveal-delay:.1s" data-reveal>
                VTAPP plans, designs, builds and maintains websites, web applications and mobile apps for startups,
                SMEs and established organisations, with search engine optimisation and technical support built in.
            </p>

            <div class="mt-9 flex flex-col gap-3 sm:flex-row" data-reveal style="--reveal-delay:.15s">
                <a href="#contact" class="btn px-6 py-3.5 text-[15px] bg-white text-[#0c0f17] shadow-lg shadow-black/20 hover:-translate-y-px hover:bg-white/90">
                    Start a project <i class="icon icon-arrow-right" aria-hidden="true"></i>
                </a>
                @if ($hasHomepageWork ?? false)
                    <a href="#work" class="btn border border-white/20 bg-white/5 px-6 py-3.5 text-[15px] text-white hover:bg-white/10">
                        <i class="icon icon-grid-1x2" aria-hidden="true"></i> View our work
                    </a>
                @else
                    <a href="#services" class="btn border border-white/20 bg-white/5 px-6 py-3.5 text-[15px] text-white hover:bg-white/10">
                        <i class="icon icon-grid-1x2" aria-hidden="true"></i> Explore our services
                    </a>
                @endif
            </div>

            <div class="mt-10 flex items-center gap-4" data-reveal style="--reveal-delay:.2s">
                <div class="flex -space-x-2" aria-hidden="true">
                    @foreach (['TW', 'GL', 'OM', 'EC'] as $k => $initials)
                        <span class="flex size-9 items-center justify-center rounded-full border-2 border-ink text-[11px] font-semibold text-white"
                            style="background: {{ ['#2f5bff', '#1c2687', '#3b4bb8', '#5b6cff'][$k] }}">{{ $initials }}</span>
                    @endforeach
                </div>
                <div class="text-sm leading-tight">
                    <div class="flex gap-0.5 text-amber-500" aria-hidden="true">
                        @for ($i = 0; $i < 5; $i++)<i class="icon icon-star-fill text-xs"></i>@endfor
                    </div>
                    <p class="mt-1 text-white/60"><span class="font-semibold text-white">30+ businesses</span> trust VTAPP</p>
                </div>
            </div>
        </div>

        {{-- Product composition --}}
        <div class="relative lg:col-span-6 lg:pl-8" data-reveal style="--reveal-delay:.15s">
            <div class="relative mx-auto max-w-xl lg:ml-auto lg:mr-0" data-tilt="5">
                {{-- Browser window: analytics dashboard --}}
                <div class="card overflow-hidden" style="box-shadow: var(--shadow-xl)">
                    <div class="flex items-center gap-3 border-b border-line bg-surface px-4 py-2.5">
                        <div class="flex gap-1.5" aria-hidden="true">
                            <span class="size-2.5 rounded-full bg-[#ff5f57]"></span>
                            <span class="size-2.5 rounded-full bg-[#febc2e]"></span>
                            <span class="size-2.5 rounded-full bg-[#28c840]"></span>
                        </div>
                        <div class="mx-auto flex w-3/5 items-center justify-center gap-1.5 rounded-md border border-line bg-raised px-3 py-1 text-[11px] text-subtle">
                            <i class="icon icon-lock-fill text-[9px]" aria-hidden="true"></i> app.yourbrand.com/dashboard
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-[auto_1fr]">
                        <aside class="hidden w-28 space-y-1 border-r border-line p-3 sm:block" aria-hidden="true">
                            <div class="mb-3 flex items-center gap-1.5">
                                <span class="size-4 rounded bg-brand"></span>
                                <span class="h-2 w-12 rounded bg-line-strong"></span>
                            </div>
                            @foreach (['icon-grid', 'icon-bar-chart', 'icon-people', 'icon-bag', 'icon-gear'] as $k => $icon)
                                <div class="flex items-center gap-2 rounded-md px-2 py-1.5 text-[11px] {{ $k === 1 ? 'bg-accent-soft text-accent' : 'text-subtle' }}">
                                    <i class="icon {{ $icon }}"></i><span class="h-1.5 w-10 rounded bg-current opacity-30"></span>
                                </div>
                            @endforeach
                        </aside>

                        <div class="p-4 sm:p-5" aria-hidden="true">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <p class="text-[11px] text-subtle">Overview</p>
                                    <p class="text-sm font-semibold text-fg">Performance this quarter</p>
                                </div>
                                <span class="rounded-md border border-line px-2 py-1 text-[10px] text-muted">Last 90 days</span>
                            </div>

                            <div class="mt-4 grid grid-cols-3 gap-2.5">
                                @foreach ([['Revenue', '₦4.2M', '+18.4%'], ['Sessions', '128k', '+32.1%'], ['Conversion', '4.8%', '+1.2pt']] as [$k, $v, $d])
                                    <div class="rounded-lg border border-line bg-surface p-2.5">
                                        <p class="text-[10px] text-subtle">{{ $k }}</p>
                                        <p class="mt-0.5 text-sm font-semibold text-fg">{{ $v }}</p>
                                        <p class="text-[10px] font-medium text-emerald-600 dark:text-emerald-400">{{ $d }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <div class="relative mt-4 h-32 rounded-lg border border-line p-3">
                                <div class="flex h-full items-end gap-1.5">
                                    @foreach ($bars as $i => $h)
                                        <span class="bar-grow flex-1 rounded-t-[3px] {{ $i === count($bars) - 1 ? 'bg-accent' : 'bg-accent/25' }}"
                                            style="height: {{ $h }}%; --i: {{ $i }}"></span>
                                    @endforeach
                                </div>
                                <svg class="absolute inset-3 h-[calc(100%-1.5rem)] w-[calc(100%-1.5rem)] overflow-visible" viewBox="0 0 300 100" preserveAspectRatio="none">
                                    <path class="draw-line" d="M0 78 C 30 70, 50 74, 75 60 S 120 52, 150 46 S 200 40, 225 28 S 270 20, 300 8"
                                        fill="none" stroke="var(--brand)" stroke-width="2" vector-effect="non-scaling-stroke" stroke-linecap="round" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Phone: mobile app --}}
                <div class="float-b absolute -bottom-10 -left-6 hidden w-40 sm:block lg:-left-10" aria-hidden="true">
                    <div class="rounded-[1.6rem] border border-line-strong bg-raised p-1.5" style="box-shadow: var(--shadow-xl)">
                        <div class="overflow-hidden rounded-[1.25rem] border border-line bg-bg">
                            <div class="mx-auto mt-1.5 h-1.5 w-12 rounded-full bg-line-strong"></div>
                            <div class="p-3">
                                <p class="text-[9px] text-subtle">Good morning</p>
                                <p class="text-[11px] font-semibold text-fg">Wallet</p>
                                <div class="mt-2 rounded-xl bg-ink p-2.5 text-white">
                                    <p class="text-[8px] opacity-60">Available balance</p>
                                    <p class="text-sm font-semibold">₦248,500</p>
                                    <div class="mt-1.5 flex gap-1">
                                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[7px]">Send</span>
                                        <span class="rounded bg-white/15 px-1.5 py-0.5 text-[7px]">Pay bills</span>
                                    </div>
                                </div>
                                <div class="mt-2.5 space-y-1.5">
                                    @foreach ([['icon-lightning-charge', 'Electricity', '-₦12,000'], ['icon-phone', 'Airtime', '-₦2,000'], ['icon-arrow-down-left', 'Transfer in', '+₦85,000']] as [$i, $t, $a])
                                        <div class="flex items-center gap-1.5">
                                            <span class="flex size-5 items-center justify-center rounded-md bg-accent-soft text-[9px] text-accent"><i class="icon {{ $i }}"></i></span>
                                            <span class="flex-1 text-[9px] text-fg">{{ $t }}</span>
                                            <span class="text-[9px] font-medium {{ str_starts_with($a, '+') ? 'text-emerald-600 dark:text-emerald-400' : 'text-muted' }}">{{ $a }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Floating status: performance score --}}
                <div class="float-a card absolute -right-3 -top-8 hidden items-center gap-3 px-3.5 py-3 sm:flex lg:-right-8" style="box-shadow: var(--shadow-lg)" aria-hidden="true">
                    <svg class="size-10 -rotate-90" viewBox="0 0 36 36">
                        <circle cx="18" cy="18" r="15.5" fill="none" stroke="var(--line)" stroke-width="3" />
                        <circle cx="18" cy="18" r="15.5" fill="none" stroke="#10b981" stroke-width="3" stroke-linecap="round" stroke-dasharray="97.4" stroke-dashoffset="2.9" />
                    </svg>
                    <div>
                        <p class="text-[10px] text-subtle">Performance</p>
                        <p class="text-sm font-semibold text-fg">98 / 100</p>
                    </div>
                </div>

                {{-- Floating status: deployment --}}
                <div class="float-c card absolute -bottom-6 right-4 hidden items-center gap-2.5 px-3.5 py-2.5 sm:flex lg:-right-6" style="box-shadow: var(--shadow-lg)" aria-hidden="true">
                    <span class="pulse-dot size-2 rounded-full bg-emerald-500"></span>
                    <div>
                        <p class="text-[11px] font-medium text-fg">Deployed to production</p>
                        <p class="text-[10px] text-subtle">main · 2 minutes ago</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Technology marquee --}}
    <div class="relative border-t border-white/10 bg-white/[0.02] py-6">
        <div class="container-site flex flex-col items-center gap-5 md:flex-row md:gap-10">
            <p class="shrink-0 text-xs font-medium uppercase tracking-[0.14em] text-white/45">Our technology stack</p>
            <div class="marquee w-full overflow-hidden">
                <ul class="marquee-track gap-12 pr-12">
                    @foreach (array_merge(range(1, 2)) as $loopIndex)
                        @foreach ([
                            ['icon-filetype-jsx', 'React'], ['icon-triangle', 'Next.js'], ['icon-filetype-html', 'HTML/CSS'],
                            ['icon-wind', 'Tailwind CSS'], ['icon-bezier2', 'UI/UX'], ['icon-hdd-stack', 'PostgreSQL'],
                            ['icon-database', 'SQL'], ['icon-filetype-js', 'Vue.js'], ['icon-lightning-charge', 'Livewire'],
                            ['icon-filetype-php', 'PHP'], ['icon-boxes', 'Laravel'], ['icon-pc-display', 'NativePHP / Electron'],
                            ['icon-layout-text-window', 'CMS'], ['icon-cpu', 'AI-assisted development'], ['icon-wordpress', 'WordPress'],
                            ['icon-hdd-network', 'Hostinger'], ['icon-git', 'Git'], ['icon-diagram-3', 'Infrastructure engineering'],
                        ] as [$icon, $name])
                            <li class="flex shrink-0 items-center gap-2 text-[15px] font-semibold tracking-tight text-white/70" @if ($loopIndex === 2) aria-hidden="true" @endif>
                                <i class="icon {{ $icon }} text-lg text-[#8fa2ff]"></i>{{ $name }}
                            </li>
                        @endforeach
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
