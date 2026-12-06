<section id="services" class="section relative">
    <div class="container-site">
        <div class="grid gap-6 lg:grid-cols-12 lg:items-end lg:gap-12">
            <div class="lg:col-span-6" data-reveal>
                <p class="eyebrow">Services</p>
                <h2 class="h-section">End-to-end delivery, from first brief to long-term support.</h2>
            </div>
            <p class="lead lg:col-span-5 lg:col-start-8" data-reveal style="--reveal-delay:.08s">
                One accountable team covers strategy, design, engineering and operations, giving you a single point of
                contact and a consistent standard across your entire digital presence.
            </p>
        </div>

        <div class="mt-14 grid gap-4 md:grid-cols-6">
            {{-- Website development (featured) --}}
            <article class="card spotlight lift flex flex-col overflow-hidden md:col-span-4" data-reveal>
                <div class="grid flex-1 gap-6 p-7 sm:grid-cols-2">
                    <div>
                        <span class="icon-tile"><i class="icon icon-window" aria-hidden="true"></i></span>
                        <h3 class="mt-5 text-lg font-semibold text-fg">Website development</h3>
                        <p class="mt-2 text-sm leading-relaxed text-muted">
                            Corporate websites, landing pages and e-commerce stores, built on maintainable code and
                            optimised for speed, accessibility and search from day one.
                        </p>
                        <ul class="mt-5 flex flex-wrap gap-1.5">
                            @foreach (['Laravel', 'Next.js', 'Vue.js', 'Livewire', 'Tailwind CSS'] as $t)
                                <li class="tag">{{ $t }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="relative -mb-7 -mr-7 hidden self-end overflow-hidden rounded-tl-xl border-l border-t border-line bg-ink sm:block" aria-hidden="true">
                        <div class="flex items-center gap-1.5 border-b border-white/10 px-3 py-2">
                            <span class="size-2 rounded-full bg-white/20"></span><span class="size-2 rounded-full bg-white/20"></span><span class="size-2 rounded-full bg-white/20"></span>
                            <span class="ml-2 font-mono text-[10px] text-white/50">routes/web.php</span>
                        </div>
<pre class="overflow-hidden p-4 font-mono text-[11px] leading-relaxed text-white/70"><span class="text-[#8fa2ff]">Route</span>::<span class="text-[#7ee0b8]">get</span>(<span class="text-[#ffcf8a]">'/'</span>, <span class="text-[#8fa2ff]">HomeController</span>::<span class="text-white">class</span>)
    -><span class="text-[#7ee0b8]">name</span>(<span class="text-[#ffcf8a]">'home'</span>);

<span class="text-[#8fa2ff]">Route</span>::<span class="text-[#7ee0b8]">resource</span>(<span class="text-[#ffcf8a]">'products'</span>,
    <span class="text-[#8fa2ff]">ProductController</span>::<span class="text-white">class</span>)
    -><span class="text-[#7ee0b8]">middleware</span>(<span class="text-[#ffcf8a]">'cache.headers'</span>);
<span class="text-white/35">// 98 Lighthouse · 0.8s LCP</span></pre>
                    </div>
                </div>
            </article>

            {{-- Mobile apps --}}
            <article class="card spotlight lift flex flex-col overflow-hidden p-5 sm:p-7 md:col-span-2" data-reveal style="--reveal-delay:.06s">
                <span class="icon-tile"><i class="icon icon-phone" aria-hidden="true"></i></span>
                <h3 class="mt-5 text-lg font-semibold text-fg">Mobile app development</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Native iOS and Android apps built with NativePHP, from MVP to App Store and Google Play release.
                </p>
                <div class="mt-6 flex items-end justify-center gap-3" aria-hidden="true">
                    <div class="h-24 w-14 rounded-xl border border-line-strong bg-surface p-1.5">
                        <div class="h-3 rounded bg-accent/30"></div>
                        <div class="mt-1.5 h-1.5 w-3/4 rounded bg-line-strong"></div>
                        <div class="mt-1 h-1.5 w-1/2 rounded bg-line-strong"></div>
                    </div>
                    <div class="h-32 w-16 rounded-xl border border-line-strong bg-raised p-1.5" style="box-shadow: var(--shadow-lg)">
                        <div class="h-8 rounded-md bg-ink"></div>
                        <div class="mt-1.5 space-y-1">
                            <div class="h-1.5 rounded bg-line-strong"></div>
                            <div class="h-1.5 w-2/3 rounded bg-line-strong"></div>
                            <div class="mt-2 h-4 rounded bg-accent"></div>
                        </div>
                    </div>
                </div>
            </article>

            {{-- Web applications --}}
            <article class="card spotlight lift p-5 sm:p-7 md:col-span-2" data-reveal>
                <span class="icon-tile"><i class="icon icon-diagram-3" aria-hidden="true"></i></span>
                <h3 class="mt-5 text-lg font-semibold text-fg">Web applications</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Portals, dashboards and SaaS platforms with secure authentication, role-based access and
                    third-party integrations.
                </p>
            </article>

            {{-- UI/UX --}}
            <article class="card spotlight lift p-5 sm:p-7 md:col-span-2" data-reveal style="--reveal-delay:.06s">
                <span class="icon-tile"><i class="icon icon-bezier2" aria-hidden="true"></i></span>
                <h3 class="mt-5 text-lg font-semibold text-fg">UI/UX design</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    User research, information architecture, wireframes and interactive Figma prototypes, delivered
                    as production-ready design systems.
                </p>
            </article>

            {{-- SEO with search-result visual --}}
            <article class="card spotlight lift p-5 sm:p-7 md:col-span-2" data-reveal style="--reveal-delay:.12s">
                <span class="icon-tile"><i class="icon icon-search" aria-hidden="true"></i></span>
                <h3 class="mt-5 text-lg font-semibold text-fg">Search engine optimisation</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Technical audits, keyword research, on-page optimisation and monthly performance reporting.
                </p>
                <div class="mt-5 rounded-lg border border-line bg-surface p-3" aria-hidden="true">
                    <div class="flex items-center gap-2">
                        <span class="flex size-5 items-center justify-center rounded-full bg-raised text-[9px] font-bold text-brand ring-1 ring-line">V</span>
                        <span class="text-[10px] text-subtle">yourbrand.com › services</span>
                        <span class="ml-auto rounded bg-emerald-500/10 px-1.5 py-0.5 text-[9px] font-semibold text-emerald-600 dark:text-emerald-400">#1</span>
                    </div>
                    <p class="mt-1.5 text-xs font-medium text-accent">Your Brand · Services that convert</p>
                    <div class="mt-1.5 h-1.5 w-full rounded bg-line"></div>
                    <div class="mt-1 h-1.5 w-2/3 rounded bg-line"></div>
                </div>
            </article>

            {{-- CMS --}}
            <article class="card spotlight lift p-5 sm:p-7 md:col-span-2" data-reveal>
                <span class="icon-tile"><i class="icon icon-layout-text-window" aria-hidden="true"></i></span>
                <h3 class="mt-5 text-lg font-semibold text-fg">CMS implementation</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    WordPress, headless and custom Laravel content management systems your team can run without
                    developer support.
                </p>
            </article>

            {{-- Maintenance with uptime visual --}}
            <article class="card spotlight lift p-5 sm:p-7 md:col-span-2" data-reveal style="--reveal-delay:.06s">
                <span class="icon-tile"><i class="icon icon-activity" aria-hidden="true"></i></span>
                <h3 class="mt-5 text-lg font-semibold text-fg">Maintenance &amp; support</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Managed updates, uptime monitoring, scheduled backups and defined response times.
                </p>
                <div class="mt-5" aria-hidden="true">
                    <div class="flex items-center justify-between text-[10px]">
                        <span class="flex items-center gap-1.5 font-medium text-fg"><span class="pulse-dot size-1.5 rounded-full bg-emerald-500"></span>All systems operational</span>
                        <span class="text-subtle">30 days</span>
                    </div>
                    <div class="mt-2 flex h-6 gap-[3px]">
                        @for ($i = 0; $i < 30; $i++)
                            <span class="flex-1 rounded-sm {{ $i === 17 ? 'bg-amber-400' : 'bg-emerald-500/70' }}"></span>
                        @endfor
                    </div>
                </div>
            </article>

            {{-- Performance & security --}}
            <article class="card spotlight lift p-5 sm:p-7 md:col-span-2" data-reveal style="--reveal-delay:.12s">
                <span class="icon-tile"><i class="icon icon-shield-check" aria-hidden="true"></i></span>
                <h3 class="mt-5 text-lg font-semibold text-fg">Performance &amp; security</h3>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Core Web Vitals optimisation, caching and CDN configuration, SSL, malware scanning and hardened
                    hosting.
                </p>
            </article>
        </div>

        <div class="mt-10 flex flex-col items-start justify-between gap-4 rounded-xl border border-dashed border-line-strong px-6 py-5 sm:flex-row sm:items-center" data-reveal>
            <p class="text-sm text-muted"><span class="font-medium text-fg">Have requirements outside this list?</span> We scope bespoke engagements on request.</p>
            <a href="#contact" class="link shrink-0">Discuss your requirements <i class="icon icon-arrow-right" aria-hidden="true"></i></a>
        </div>
    </div>
</section>
