<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.site.head')
    <title>Unsubscribe · VTAPP</title>
    <meta name="robots" content="noindex" />
</head>

<body class="min-h-screen bg-bg text-fg">
    <div class="relative flex min-h-screen flex-col overflow-hidden">
        <div class="brand-light pointer-events-none absolute left-1/2 top-1/3 size-[38rem] -translate-x-1/2 -translate-y-1/2 opacity-60" aria-hidden="true"></div>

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
            <div class="container-site py-16">
                <livewire:auth.unsubscribe />
            </div>
        </main>

        <footer class="relative z-10 border-t border-line">
            <div class="container-site flex flex-col items-center justify-between gap-2 py-5 text-xs text-subtle sm:flex-row">
                <p>&copy; {{ date('Y') }} Virtual Tech Applications. All rights reserved.</p>
                <p>Questions? <a href="mailto:hello@vtapp.com.ng" class="font-medium text-muted hover:text-fg">hello@vtapp.com.ng</a></p>
            </div>
        </footer>
    </div>

    @include('partials.site.scripts')
</body>

</html>
