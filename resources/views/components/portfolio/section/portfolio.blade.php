@php
    use App\Models\Project;

    try {
        $dbProjects = Project::portfolio()->active()->ordered()->get();
    } catch (\Exception $e) {
        $dbProjects = collect();
    }


    $items = $dbProjects->map(fn ($p) => [
            'title' => $p->title,
            'category' => $p->category,
            'short_description' => $p->short_description,
            'tags' => $p->technologies ?? [],
            'image' => $p->featured_image_url,
            'link' => $p->live_url,
            'github' => $p->github_url,
        ]);

    $categories = $items->pluck('category')->filter()->unique()->values();
@endphp

@if ($items->isNotEmpty())
<section id="work" class="section">
    <div class="container-site">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div class="max-w-2xl" data-reveal>
                <p class="eyebrow">Selected work</p>
                <h2 class="h-section">Projects I have designed and delivered.</h2>
            </div>

            @if ($categories->count() > 1)
                <div class="inline-flex flex-wrap gap-1 self-start rounded-lg border border-line bg-surface p-1 md:self-auto" role="group" aria-label="Filter projects" data-reveal>
                    <button type="button" data-filter="all" aria-pressed="true"
                        class="rounded-md px-3.5 py-1.5 text-sm font-medium text-muted transition-colors hover:text-fg aria-pressed:bg-raised aria-pressed:text-fg aria-pressed:shadow-sm">All</button>
                    @foreach ($categories as $cat)
                        <button type="button" data-filter="{{ $cat }}" aria-pressed="false"
                            class="rounded-md px-3.5 py-1.5 text-sm font-medium capitalize text-muted transition-colors hover:text-fg aria-pressed:bg-raised aria-pressed:text-fg aria-pressed:shadow-sm">{{ $cat }}</button>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-10 md:mt-12" data-carousel>
        <x-site.carousel-controls label="projects" class="mb-3" />
        <div class="carousel-track -mx-5 flex snap-x snap-mandatory gap-4 overflow-x-auto overscroll-x-contain px-5 pb-6 pt-2 scroll-px-5 sm:-mx-8 sm:px-8 sm:scroll-px-8 md:gap-6" data-carousel-track>
            @foreach ($items as $index => $project)
                @php
                    $link = $project['link'] ?? null;
                    $github = $project['github'] ?? null;
                @endphp
                <article class="w-[85%] shrink-0 snap-start sm:w-[62%] md:w-[calc((100%-1.5rem)/2)] lg:w-[calc((100%-3rem)/3)] card spotlight lift group flex flex-col overflow-hidden" data-category="{{ $project['category'] }}"
                    data-reveal style="--reveal-delay: {{ ($index % 3) * 0.08 }}s">
                    <div class="m-2 mb-0 overflow-hidden rounded-t-lg border border-b-0 border-line bg-surface">
                        <div class="flex items-center gap-1.5 border-b border-line px-3 py-2" aria-hidden="true">
                            <span class="size-2 rounded-full bg-line-strong"></span>
                            <span class="size-2 rounded-full bg-line-strong"></span>
                            <span class="size-2 rounded-full bg-line-strong"></span>
                        </div>
                        <div class="relative aspect-[16/10] overflow-hidden">
                            @if (!empty($project['image']))
                                <img decoding="async" src="{{ $project['image'] }}" alt="{{ $project['title'] }}" loading="lazy"
                                    class="size-full object-cover object-top transition-transform duration-700 group-hover:scale-[1.04]">
                            @else
                                <div class="flex size-full flex-col items-center justify-center gap-3 bg-gradient-to-b from-surface to-bg">
                                    <span class="flex size-12 items-center justify-center rounded-xl border border-line bg-raised text-xl text-accent" style="box-shadow: var(--shadow-lg)">
                                        <i class="bi {{ match (strtolower($project['category'] ?? '')) { 'mobile' => 'bi-phone', 'cross-platform' => 'bi-laptop', 'open-source' => 'bi-github', 'design' => 'bi-bezier2', default => 'bi-window' } }}" aria-hidden="true"></i>
                                    </span>
                                    <span class="text-sm font-medium text-muted">{{ $project['title'] }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-1 flex-col border-t border-line p-6">
                        <x-site.platform-icons :category="$project['category'] ?? null" :tags="$project['tags'] ?? []" />
                        <h3 class="mt-2 text-lg font-semibold text-fg">{{ $project['title'] }}</h3>
                        <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-muted">{{ $project['short_description'] }}</p>
                        @if (!empty($project['tags']))
                            <ul class="mt-4 flex flex-wrap gap-1.5">
                                @foreach ($project['tags'] as $tag)<li class="tag">{{ $tag }}</li>@endforeach
                            </ul>
                        @endif
                        @if (($link && $link !== '#') || ($github && $github !== '#'))
                            <div class="mt-auto flex gap-4 pt-6">
                                @if ($link && $link !== '#')
                                    <a href="{{ $link }}" target="_blank" rel="noopener" class="link">Live site <i class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                                @endif
                                @if ($github && $github !== '#')
                                    <a href="{{ $github }}" target="_blank" rel="noopener" class="link !text-muted hover:!text-fg"><i class="bi bi-github" aria-hidden="true"></i> Source</a>
                                @endif
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
        </div>
    </div>
</section>
@endif
