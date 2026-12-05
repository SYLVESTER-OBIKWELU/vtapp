@php
    use App\Models\Project;

    try {
        $projects = Project::homepage()->active()->ordered()->take(6)->get();
    } catch (\Exception $e) {
        $projects = collect();
    }

    // Shown only until projects are added in the admin panel.
    $fallbackProjects = [
        ['title' => 'E-commerce platform', 'category' => 'Web',
         'short_description' => 'Online store with inventory management, payment processing and sales reporting.',
         'tags' => ['Laravel', 'Vue.js', 'Stripe']],
        ['title' => 'Mobile banking app', 'category' => 'Mobile',
         'short_description' => 'Mobile banking client with biometric sign-in, real-time transactions and budgeting tools.',
         'tags' => ['React Native', 'Node.js', 'MongoDB']],
        ['title' => 'SaaS analytics dashboard', 'category' => 'Web',
         'short_description' => 'Reporting dashboard with real-time data visualisation and configurable exports.',
         'tags' => ['React', 'TypeScript', 'Tailwind CSS']],
    ];

    $items = $projects->isNotEmpty()
        ? $projects->map(fn ($p) => [
            'title' => $p->title,
            'category' => $p->category,
            'short_description' => $p->short_description,
            'tags' => $p->technologies ?? [],
            'image' => $p->featured_image ? asset('storage/' . $p->featured_image) : null,
            'link' => $p->live_url,
        ])
        : collect($fallbackProjects);
@endphp

<section id="work" class="section relative">
    <div class="container-site">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div class="max-w-2xl" data-reveal>
                <p class="eyebrow">Selected work</p>
                <h2 class="h-section">Recent projects.</h2>
                <p class="lead">A selection of websites, applications and platforms we have designed and delivered.</p>
            </div>
            <a href="{{ route('portfolio') }}#work" class="btn btn-secondary self-start md:self-auto" data-reveal>
                Full portfolio <i class="bi bi-arrow-right" aria-hidden="true"></i>
            </a>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($items as $index => $project)
                @php $link = $project['link'] ?? null; @endphp
                <article class="card spotlight lift group flex flex-col overflow-hidden" data-reveal style="--reveal-delay: {{ ($index % 3) * 0.08 }}s">
                    {{-- Browser frame --}}
                    <div class="m-2 mb-0 overflow-hidden rounded-t-lg border border-b-0 border-line bg-surface">
                        <div class="flex items-center gap-1.5 border-b border-line px-3 py-2" aria-hidden="true">
                            <span class="size-2 rounded-full bg-line-strong"></span>
                            <span class="size-2 rounded-full bg-line-strong"></span>
                            <span class="size-2 rounded-full bg-line-strong"></span>
                        </div>
                        <div class="relative aspect-[16/10] overflow-hidden">
                            @if (!empty($project['image']))
                                <img src="{{ $project['image'] }}" alt="{{ $project['title'] }}" loading="lazy"
                                    class="size-full object-cover object-top transition-transform duration-700 group-hover:scale-[1.04]">
                            @else
                                <div class="relative flex size-full flex-col items-center justify-center gap-3 bg-gradient-to-b from-surface to-bg">
                                    <span class="flex size-12 items-center justify-center rounded-xl border border-line bg-raised text-xl text-accent" style="box-shadow: var(--shadow-lg)">
                                        <i class="bi {{ match (strtolower($project['category'] ?? '')) { 'mobile' => 'bi-phone', 'design' => 'bi-bezier2', default => 'bi-window' } }}" aria-hidden="true"></i>
                                    </span>
                                    <span class="text-sm font-medium text-muted">{{ $project['title'] }}</span>
                                </div>
                            @endif
                            @if ($link && $link !== '#')
                                <div class="absolute inset-0 flex items-center justify-center bg-ink/60 opacity-0 backdrop-blur-[2px] transition-opacity duration-300 group-hover:opacity-100">
                                    <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-medium text-[#0c0f17]">
                                        View live site <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-1 flex-col border-t border-line p-6">
                        @if (!empty($project['category']))
                            <p class="text-xs font-medium uppercase tracking-[0.12em] text-accent">{{ $project['category'] }}</p>
                        @endif
                        <h3 class="mt-2 text-lg font-semibold text-fg">
                            @if ($link && $link !== '#')
                                <a href="{{ $link }}" target="_blank" rel="noopener" class="after:absolute after:inset-0">{{ $project['title'] }}</a>
                            @else
                                {{ $project['title'] }}
                            @endif
                        </h3>
                        <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-muted">{{ $project['short_description'] }}</p>

                        @if (!empty($project['tags']))
                            <ul class="mt-auto flex flex-wrap gap-1.5 pt-5">
                                @foreach ($project['tags'] as $tag)
                                    <li class="tag">{{ $tag }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
