<section id="about" class="section">
    <div class="container-site grid gap-12 lg:grid-cols-12 lg:gap-16">
        <div class="lg:sticky lg:top-24 lg:col-span-5 lg:self-start" data-reveal>
            <div class="relative overflow-hidden rounded-2xl border border-line" style="box-shadow: var(--shadow-lg)">
                <img decoding="async" src="{{ asset('portfolio/img/portrait-about-1080.jpg') }}"
                        srcset="{{ asset('portfolio/img/portrait-about-640.jpg') }} 640w, {{ asset('portfolio/img/portrait-about-1080.jpg') }} 1080w"
                        sizes="(min-width: 1024px) 38vw, 90vw" width="1080" height="1350" alt="Sylvester Obikwelu at work" loading="lazy"
                    class="aspect-[4/5] w-full object-cover">
                <div class="absolute inset-x-3 bottom-3 flex items-center justify-between rounded-xl border border-white/15 bg-ink/70 px-4 py-3 text-white">
                    <div>
                        <p class="text-sm font-semibold">Based in Awka / Abuja, Nigeria</p>
                        <p class="text-xs text-white/60">Working with clients locally and remotely</p>
                    </div>
                    <i class="icon icon-geo-alt text-lg text-[#8fa2ff]" aria-hidden="true"></i>
                </div>
            </div>
        </div>

        <div class="lg:sticky lg:top-24 lg:col-span-7 lg:self-start lg:pt-4">
            <div data-reveal>
                <p class="eyebrow">About</p>
                <h2 class="h-section">Engineering digital products that create measurable business value.</h2>
                <div class="mt-6 space-y-4 text-base leading-relaxed text-muted">
                    <p>
                        I am an experienced full-stack engineer and system architect with five years of professional
                        experience, and the founder of VTAPP. I design the architecture of complex products and lead
                        them through delivery: fintech and payment platforms, AI-assisted trading systems, sports and
                        e-commerce platforms, and content-managed websites.
                    </p>
                    <p>
                        I work across the full lifecycle: system design, UI/UX, front-end and back-end engineering,
                        infrastructure and long-term maintenance. My primary stack is PHP and Laravel with React,
                        Next.js, Vue.js and Livewire on PostgreSQL, and I build mobile and desktop apps with NativePHP.
                    </p>
                </div>
            </div>

            <dl class="mt-10 grid gap-px overflow-hidden rounded-xl border border-line bg-line sm:grid-cols-2" data-reveal style="--reveal-delay:.08s">
                @foreach ([
                    ['icon-person', 'Name', 'Sylvester Obikwelu', null],
                    ['icon-geo-alt', 'Location', 'Awka / Abuja, Nigeria', null],
                    ['icon-envelope', 'Email', 'theopensly@gmail.com', 'mailto:theopensly@gmail.com'],
                    ['icon-circle-fill', 'Availability', 'Open to new engagements', null],
                ] as [$icon, $label, $value, $href])
                    <div class="flex items-center gap-4 bg-raised px-5 py-4">
                        <span class="icon-tile {{ $label === 'Availability' ? '!text-emerald-500 [&_i]:text-[8px]' : '' }}"><i class="icon {{ $icon }}" aria-hidden="true"></i></span>
                        <div class="min-w-0">
                            <dt class="text-xs text-muted">{{ $label }}</dt>
                            <dd class="truncate text-sm font-medium text-fg">
                                @if ($href)<a href="{{ $href }}" class="hover:text-accent">{{ $value }}</a>@else{{ $value }}@endif
                            </dd>
                        </div>
                    </div>
                @endforeach
            </dl>

            <div class="mt-10 grid grid-cols-3 gap-6 border-t border-line pt-8" data-reveal style="--reveal-delay:.12s">
                @foreach ([[5, '+', 'Years of experience'], [50, '+', 'Projects delivered'], [30, '+', 'Clients served']] as [$n, $suf, $label])
                    <div>
                        <p class="text-3xl font-semibold tracking-tight text-fg sm:text-4xl" data-count="{{ $n }}" data-suffix="{{ $suf }}">{{ $n }}{{ $suf }}</p>
                        <p class="mt-1 text-sm text-muted">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
