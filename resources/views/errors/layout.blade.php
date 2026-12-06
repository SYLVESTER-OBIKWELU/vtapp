{{--
    Shared layout for HTTP error pages (errors::404 etc.).
    Deliberately self-contained: no database, session or auth calls, so it still
    renders when the application itself is failing.

    Sections: code, title, message, icon (an icon-* class), actions (optional, replaces default buttons).
--}}
@php
    $inAdmin = request()->is('vtadmin*') || request()->is('settings*');
    $home = $inAdmin ? url('vtadmin/dashboard') : url('/');
    $code = trim($__env->yieldContent('code'));
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.site.head')
    <title>@yield('title') · VTAPP</title>
    <meta name="robots" content="noindex" />
</head>

<body class="min-h-screen bg-bg text-fg">
    <div class="relative flex min-h-screen flex-col overflow-hidden">
        {{-- Soft brand glow --}}
        <div class="brand-light pointer-events-none absolute left-1/2 top-[38%] size-[42rem] -translate-x-1/2 -translate-y-1/2 opacity-70" aria-hidden="true"></div>

        <header class="relative z-10">
            <div class="container-site flex h-16 items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5" aria-label="VTAPP home">
                    <x-site.logo class="h-7 w-auto" />
                    <span class="text-[0.9375rem] font-semibold tracking-tight">VTAPP</span>
                </a>
                <x-site.theme-switch />
            </div>
        </header>

        <main class="relative z-10 flex flex-1 items-center">
            <div class="container-site py-16 text-center sm:py-24">
                <p class="eyebrow">
                    <span class="font-mono">Error {{ $code }}</span>
                </p>

                {{-- Large outlined status code --}}
                <p class="mt-8 select-none font-semibold leading-none tracking-tighter text-transparent text-[6.5rem] sm:text-[9rem] lg:text-[11rem]"
                    style="-webkit-text-stroke: 2px color-mix(in oklab, var(--accent) 55%, var(--line-strong));" aria-hidden="true">{{ $code }}</p>

                <div class="mx-auto -mt-4 flex size-14 items-center justify-center rounded-2xl border border-line bg-raised text-2xl text-accent sm:-mt-6" style="box-shadow: var(--shadow-xl)" aria-hidden="true">
                    <i class="icon @yield('icon', 'icon-exclamation-circle')"></i>
                </div>

                <h1 class="mx-auto mt-7 max-w-2xl text-3xl font-semibold tracking-tight text-fg sm:text-4xl" style="text-wrap: balance">@yield('title')</h1>
                <p class="mx-auto mt-4 max-w-xl text-base leading-relaxed text-muted sm:text-lg" style="text-wrap: pretty">@yield('message')</p>

                <div class="mt-9 flex flex-wrap items-center justify-center gap-3">
                    @hasSection('actions')
                        @yield('actions')
                    @else
                        <a href="{{ $home }}" class="btn btn-primary px-5 py-3">
                            <i class="icon {{ $inAdmin ? 'icon-grid-1x2' : 'icon-house' }}" aria-hidden="true"></i> {{ $inAdmin ? 'Back to dashboard' : 'Back to homepage' }}
                        </a>
                        <button type="button" onclick="history.length > 1 ? history.back() : (location.href = '{{ $home }}')" class="btn btn-secondary px-5 py-3">
                            <i class="icon icon-arrow-left" aria-hidden="true"></i> Go back
                        </button>
                    @endif
                </div>

                @unless ($inAdmin || $code === '503')
                    <nav class="mx-auto mt-14 max-w-2xl" aria-label="Helpful links">
                        <p class="text-xs font-medium uppercase tracking-[0.12em] text-subtle">You might be looking for</p>
                        <ul class="mt-4 grid gap-3 text-left sm:grid-cols-3">
                            @foreach ([
                                [url('/#work'), 'icon-kanban', 'Our work', 'Recent projects'],
                                [url('/#services'), 'icon-layers', 'Services', 'What we build'],
                                [url('/#contact'), 'icon-chat-square-text', 'Contact', 'Start a project'],
                            ] as [$href, $icon, $label, $hint])
                                <li>
                                    <a href="{{ $href }}" class="card group flex items-center gap-3 p-4 transition-colors hover:border-line-strong">
                                        <span class="icon-tile size-9 text-base"><i class="icon {{ $icon }}" aria-hidden="true"></i></span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-sm font-medium text-fg">{{ $label }}</span>
                                            <span class="block text-xs text-subtle">{{ $hint }}</span>
                                        </span>
                                        <i class="icon icon-arrow-right text-subtle transition-transform group-hover:translate-x-0.5" aria-hidden="true"></i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                @endunless
            </div>
        </main>

        <footer class="relative z-10 border-t border-line">
            <div class="container-site flex flex-col items-center justify-between gap-2 py-5 text-xs text-subtle sm:flex-row">
                <p>&copy; {{ date('Y') }} Virtual Tech Applications. All rights reserved.</p>
                <p>Need help? <a href="mailto:hello@vtapp.com.ng" class="font-medium text-muted hover:text-fg">hello@vtapp.com.ng</a></p>
            </div>
        </footer>
    </div>
</body>

</html>
