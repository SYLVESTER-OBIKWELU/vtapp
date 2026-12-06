<section id="about" class="section border-t border-line">
    <div class="container-site grid gap-12 lg:grid-cols-12">
        <div class="lg:sticky lg:top-24 lg:col-span-6 lg:self-start" data-reveal>
            <p class="eyebrow">About VTAPP</p>
            <h2 class="h-section">A focused team of engineers and designers.</h2>
            <div class="mt-6 space-y-4 text-base leading-relaxed text-muted">
                <p>
                    VTAPP (Virtual Tech Applications) is a digital agency that designs, develops and maintains websites,
                    web applications and mobile apps. We work with startups launching a first product, small businesses
                    establishing an online presence, and organisations that need a scalable platform.
                </p>
                <p>
                    Our engagements are structured around measurable business outcomes: qualified leads, online sales,
                    operational efficiency and search visibility. We stay involved after launch, so the products we
                    build continue to perform.
                </p>
            </div>
            <a href="{{ route('portfolio') }}" class="card spotlight lift group mt-10 flex items-center gap-4 p-4 pr-5 sm:inline-flex">
                <img decoding="async" src="{{ asset('portfolio/img/Portfolio_zoom.jpg') }}" alt="Sylvester Obikwelu" class="size-14 rounded-lg object-cover">
                <div>
                    <p class="text-sm font-semibold text-fg">Sylvester Obikwelu</p>
                    <p class="text-sm text-muted">Founder &amp; Lead System Architect</p>
                </div>
                <span class="ml-auto flex size-9 items-center justify-center rounded-full border border-line text-fg transition-colors group-hover:border-accent group-hover:bg-accent group-hover:text-white sm:ml-6">
                    <i class="icon icon-arrow-up-right" aria-hidden="true"></i>
                </span>
            </a>
        </div>

        <dl class="card divide-y divide-line px-6 lg:sticky lg:top-24 lg:col-span-5 lg:col-start-8 lg:self-start" data-reveal style="--reveal-delay:.08s">
            @foreach ([
                ['Mission', 'To give businesses of every size access to well-engineered, well-designed technology, and to support it for the long term.'],
                ['Vision', 'To be the technology partner of choice for growing brands in Africa and internationally.'],
                ['Approach', 'Technical expertise combined with commercial strategy, so that every website and application is built to rank, convert and scale.'],
                ['Location', 'Awka and Abuja, Nigeria. Serving clients nationwide and remotely.'],
            ] as [$term, $desc])
                <div class="grid gap-1 py-5 sm:grid-cols-3 sm:gap-4">
                    <dt class="flex items-center gap-2 text-sm font-semibold text-fg"><span class="size-1.5 rounded-full bg-accent"></span>{{ $term }}</dt>
                    <dd class="text-sm leading-relaxed text-muted sm:col-span-2">{{ $desc }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>
