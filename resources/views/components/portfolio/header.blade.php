@php
    $links = [
        ['href' => '#about', 'label' => 'About'],
        ['href' => '#experience', 'label' => 'Experience'],
        ['href' => '#skills', 'label' => 'Skills'],
        ['href' => '#services', 'label' => 'Services'],
    ];
    if ($hasPortfolioWork ?? false) {
        array_splice($links, 3, 0, [['href' => '#work', 'label' => 'Work']]);
    }
@endphp

<header class="site-header is-over sticky top-0 z-50 border-b border-transparent bg-bg transition-colors duration-300" data-overlay>
    <div class="container-site flex h-16 items-center justify-between gap-6">
        <a href="#top" class="flex items-center gap-3" aria-label="Sylvester Obikwelu, back to top">
            <img decoding="async" src="{{ asset('portfolio/img/Portfolio_zoom.jpg') }}" alt="" class="size-8 rounded-full object-cover ring-2 ring-white/20">
            <span class="text-[15px] font-semibold tracking-tight">Sylvester Obikwelu</span>
        </a>

        <nav class="hidden lg:block" aria-label="Primary">
            <ul class="flex items-center gap-1">
                @foreach ($links as $link)
                    <li><a href="{{ $link['href'] }}" class="nav-link">{{ $link['label'] }}</a></li>
                @endforeach
                <li><a href="{{ route('home') }}" class="nav-link inline-flex items-center gap-1.5">VTAPP <i class="icon icon-arrow-up-right text-xs" aria-hidden="true"></i></a></li>
            </ul>
        </nav>

        <div class="flex items-center gap-3">
            <x-site.theme-switch class="hidden sm:inline-flex" />
            <a href="#contact" class="btn btn-primary hidden lg:inline-flex">Work with me</a>

            <button type="button" class="flex size-9 items-center justify-center rounded-md border border-line text-lg lg:hidden"
                data-nav-toggle aria-expanded="false" aria-controls="mobile-nav">
                <i class="icon icon-list" data-icon-open aria-hidden="true"></i>
                <i class="icon icon-x-lg text-base" data-icon-close hidden aria-hidden="true"></i>
                <span class="sr-only">Toggle navigation</span>
            </button>
        </div>
    </div>

    <div id="mobile-nav" class="fixed inset-x-0 bottom-0 top-16 z-40 overflow-y-auto overscroll-contain border-t border-line bg-bg text-fg lg:hidden" data-nav-panel data-lenis-prevent hidden>
        <nav class="container-site flex min-h-full flex-col gap-1 py-4 pb-10" aria-label="Mobile">
            @foreach ($links as $link)
                <a href="{{ $link['href'] }}" class="rounded-md px-3 py-3 text-base font-medium hover:bg-surface">{{ $link['label'] }}</a>
            @endforeach
            <a href="{{ route('home') }}" class="rounded-md px-3 py-3 text-base font-medium hover:bg-surface">VTAPP agency</a>
            <div class="mt-4 flex items-center justify-between border-t border-line px-3 pt-5">
                <span class="text-sm text-muted">Appearance</span>
                <x-site.theme-switch />
            </div>
            <a href="#contact" class="btn btn-primary mt-5 py-3">Work with me</a>
        </nav>
    </div>
</header>
