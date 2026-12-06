{{--
    Full project details, rendered into a <template> on each project card and
    copied into the shared project modal (x-site.project-dialogs) by site.js.
--}}
@props(['project'])

@php
    $link = $project['link'] ?? null;
    $github = $project['github'] ?? null;
    $video = $project['video'] ?? null;
    $usable = fn ($url) => $url && $url !== '#';

    // Turn the plain-text description into paragraphs, headed lists and lists.
    $blocks = collect(preg_split('/\R{2,}/', trim((string) ($project['full_description'] ?? ''))))
        ->filter()
        ->map(function ($block) {
            $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', $block)), 'strlen'));
            $isItem = fn ($line) => str_starts_with($line, '- ');
            $heading = null;
            if (count($lines) > 1 && ! $isItem($lines[0]) && collect(array_slice($lines, 1))->every($isItem)) {
                $heading = array_shift($lines);
            }
            if ($lines && collect($lines)->every($isItem)) {
                return ['heading' => $heading, 'items' => array_map(fn ($l) => substr($l, 2), $lines)];
            }

            return ['heading' => $heading, 'text' => implode("\n", $lines)];
        });
@endphp

@if (!empty($project['image']))
    <div class="relative border-b border-line bg-surface">
        <img src="{{ $project['image'] }}" alt="{{ $project['title'] }} preview" decoding="async"
            class="max-h-[46vh] w-full object-cover object-top">
        <button type="button" data-image-expand data-src="{{ $project['image'] }}" data-alt="{{ $project['title'] }} preview"
            class="absolute bottom-3 right-3 inline-flex items-center gap-2 rounded-full border border-white/15 bg-ink/80 px-3.5 py-2 text-xs font-medium text-white transition-colors hover:bg-ink">
            <i class="icon icon-arrows-angle-expand" aria-hidden="true"></i> View full image
        </button>
    </div>
@endif

<div class="p-6 sm:p-8">
    <div class="{{ empty($project['image']) ? 'pr-12' : '' }}">
        <x-site.platform-icons :category="$project['category'] ?? null" :tags="$project['tags'] ?? []" />
    </div>
    <h2 id="project-modal-title" class="mt-2 text-2xl font-semibold tracking-tight text-fg sm:text-3xl">{{ $project['title'] }}</h2>
    @if (!empty($project['short_description']))
        <p class="mt-3 text-base leading-relaxed text-muted">{{ $project['short_description'] }}</p>
    @endif

    @if ($usable($link) || $usable($github) || $usable($video))
        <div class="mt-6 flex flex-wrap gap-3">
            @if ($usable($link))
                <a href="{{ $link }}" target="_blank" rel="noopener" class="btn btn-primary">Visit live site <i class="icon icon-arrow-up-right" aria-hidden="true"></i></a>
            @endif
            @if ($usable($github))
                <a href="{{ $github }}" target="_blank" rel="noopener" class="btn btn-secondary"><i class="icon icon-github" aria-hidden="true"></i> Source code</a>
            @endif
            @if ($usable($video))
                <a href="{{ $video }}" target="_blank" rel="noopener" class="btn btn-secondary"><i class="icon icon-play-circle" aria-hidden="true"></i> Watch demo</a>
            @endif
        </div>
    @endif

    @if ($blocks->isNotEmpty())
        <div class="mt-8 space-y-5 border-t border-line pt-8 text-sm leading-relaxed text-muted sm:text-[0.95rem]">
            @foreach ($blocks as $block)
                <div>
                    @if ($block['heading'])
                        <h3 class="mb-2 text-sm font-semibold text-fg">{{ $block['heading'] }}</h3>
                    @endif
                    @isset($block['items'])
                        <ul class="space-y-1.5">
                            @foreach ($block['items'] as $item)
                                <li class="flex gap-2.5"><i class="icon icon-check2 mt-0.5 shrink-0 text-accent" aria-hidden="true"></i><span>{{ $item }}</span></li>
                            @endforeach
                        </ul>
                    @else
                        <p class="whitespace-pre-line">{{ $block['text'] }}</p>
                    @endisset
                </div>
            @endforeach
        </div>
    @endif

    @if (!empty($project['tags']))
        <div class="mt-8 border-t border-line pt-6">
            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-subtle">Technologies</p>
            <ul class="mt-3 flex flex-wrap gap-1.5">
                @foreach ($project['tags'] as $tag)<li class="tag">{{ $tag }}</li>@endforeach
            </ul>
        </div>
    @endif
</div>
