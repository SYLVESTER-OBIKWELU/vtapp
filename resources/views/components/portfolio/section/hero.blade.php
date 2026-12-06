@php
    $socials = [
        ['bi-linkedin', 'LinkedIn', 'https://www.linkedin.com/in/sylvester-obikwelu-997aa9241/'],
        ['bi-github', 'GitHub', 'https://github.com/SYLVESTER-OBIKWELU'],
        ['bi-gitlab', 'GitLab', 'https://gitlab.com/SYLVESTER-OBIKWELU'],
        ['bi-twitter-x', 'X', 'https://x.com/Donvestar'],
        ['bi-instagram', 'Instagram', 'https://www.instagram.com/iam_donvest/'],
        ['bi-facebook', 'Facebook', 'https://web.facebook.com/DONVESTER1'],
    ];
@endphp

<section id="top" class="relative isolate -mt-16 overflow-hidden bg-ink pt-16 text-white">
    <img src="{{ asset('portfolio/img/Portfolio-bg.jpg') }}" alt="" aria-hidden="true" fetchpriority="high" decoding="async"
        class="pointer-events-none absolute inset-0 -z-10 size-full object-cover opacity-[0.12] grayscale">
    <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true"
        style="background:
            radial-gradient(50rem 34rem at 80% 40%, rgb(47 91 255 / .30), transparent 60%),
            linear-gradient(180deg, rgb(7 11 36 / .6) 0%, rgb(7 11 36 / .88) 70%, #070b24 100%);"></div>

    <div class="container-site grid items-center gap-14 pb-20 pt-10 sm:gap-16 sm:pb-24 sm:pt-20 lg:grid-cols-12 lg:gap-12 lg:pb-32 lg:pt-24">
        <div class="lg:col-span-7">
            <p class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.06] px-3 py-1 text-xs font-medium text-white/80" data-reveal>
                <span class="pulse-dot size-1.5 rounded-full bg-emerald-400"></span> Available for new engagements
            </p>

            <h1 class="mt-6 text-[2.35rem] font-semibold leading-[1.05] tracking-[-0.03em] sm:text-6xl xl:text-[4.25rem]" data-reveal style="--reveal-delay:.05s">
                Sylvester Obikwelu
            </h1>
            <p class="mt-4 text-xl font-medium text-[#8fa2ff] sm:text-2xl" data-reveal style="--reveal-delay:.08s">
                Senior full-stack engineer &amp; system architect
            </p>

            <p class="mt-6 max-w-xl text-lg leading-relaxed text-white/70" style="text-wrap: pretty; --reveal-delay:.1s" data-reveal>
                Five years of designing and shipping production systems: web platforms, mobile and desktop apps built
                with NativePHP, and AI-powered products. Founder of VTAPP, leading architecture from first design to
                deployment, infrastructure and long-term maintenance.
            </p>

            <div class="mt-9 flex flex-col gap-3 sm:flex-row" data-reveal style="--reveal-delay:.15s">
                <a href="#contact" class="btn bg-white px-6 py-3.5 text-[15px] text-[#0c0f17] shadow-lg shadow-black/20 hover:-translate-y-px hover:bg-white/90">
                    Work with me <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
                @if ($hasPortfolioWork ?? false)
                    <a href="#work" class="btn border border-white/20 bg-white/5 px-6 py-3.5 text-[15px] text-white hover:bg-white/10">
                        <i class="bi bi-grid-1x2" aria-hidden="true"></i> View selected work
                    </a>
                @else
                    <a href="#experience" class="btn border border-white/20 bg-white/5 px-6 py-3.5 text-[15px] text-white hover:bg-white/10">
                        <i class="bi bi-briefcase" aria-hidden="true"></i> View experience
                    </a>
                @endif
            </div>

            <ul class="mt-10 flex items-center gap-2" data-reveal style="--reveal-delay:.2s">
                @foreach ($socials as [$icon, $label, $url])
                    <li>
                        <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $label }}"
                            class="flex size-10 items-center justify-center rounded-lg border border-white/15 bg-white/5 text-white/70 transition-colors hover:border-white/40 hover:text-white">
                            <i class="bi {{ $icon }}" aria-hidden="true"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Portrait composition --}}
        <div class="relative mx-auto w-full max-w-sm lg:col-span-5 lg:max-w-none" data-reveal style="--reveal-delay:.12s">
            <div class="relative" data-tilt="4">
                <div class="overflow-hidden rounded-2xl border border-white/15 bg-white/5 p-2" style="box-shadow: 0 40px 80px -20px rgb(0 0 0 / .6)">
                    <img decoding="async" src="{{ asset('portfolio/img/portrait-hero-1080.jpg') }}"
                        srcset="{{ asset('portfolio/img/portrait-hero-640.jpg') }} 640w, {{ asset('portfolio/img/portrait-hero-1080.jpg') }} 1080w"
                        sizes="(min-width: 1024px) 34vw, 90vw" width="1080" height="1350" alt="Portrait of Sylvester Obikwelu"
                        class="aspect-[4/5] w-full rounded-xl object-cover object-top">
                </div>

                <div class="float-a absolute -left-6 top-10 flex items-center gap-3 rounded-xl border border-line bg-raised px-4 py-3 text-fg sm:-left-10" style="box-shadow: var(--shadow-xl)" aria-hidden="true">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-accent-soft text-accent"><i class="bi bi-briefcase"></i></span>
                    <div>
                        <p class="text-lg font-semibold leading-none">5+ years</p>
                        <p class="mt-1 text-[11px] text-muted">Professional experience</p>
                    </div>
                </div>

                <div class="float-b absolute -right-4 bottom-24 flex items-center gap-3 rounded-xl border border-line bg-raised px-4 py-3 text-fg sm:-right-8" style="box-shadow: var(--shadow-xl)" aria-hidden="true">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-accent-soft text-accent"><i class="bi bi-rocket-takeoff"></i></span>
                    <div>
                        <p class="text-lg font-semibold leading-none">50+</p>
                        <p class="mt-1 text-[11px] text-muted">Projects delivered</p>
                    </div>
                </div>

                <div class="float-c absolute -bottom-5 left-6 right-6 rounded-xl border border-line bg-raised px-4 py-3 text-fg" style="box-shadow: var(--shadow-xl)" aria-hidden="true">
                    <p class="text-[11px] text-muted">Core stack</p>
                    <p class="mt-0.5 font-mono text-xs font-medium">Laravel · Next.js · NativePHP · PostgreSQL</p>
                </div>
            </div>
        </div>
    </div>
</section>
