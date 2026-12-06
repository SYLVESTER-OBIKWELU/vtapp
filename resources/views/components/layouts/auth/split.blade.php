{{-- Admin sign-in layout: navy brand panel (large screens) + form column. Loads the admin bundle. --}}
@props(['title' => null])
<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.admin.head', ['title' => $title ?? null])
</head>

<body class="min-h-screen bg-bg text-fg antialiased">
    <div class="grid min-h-svh lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
        {{-- Brand panel --}}
        <aside class="relative hidden overflow-hidden bg-[#070b24] p-10 text-white lg:flex lg:flex-col xl:p-14" aria-hidden="true">
            <div class="pointer-events-none absolute -left-32 -top-32 size-[34rem] rounded-full" style="background: radial-gradient(closest-side, rgb(47 91 255 / 0.28), transparent)"></div>
            <div class="pointer-events-none absolute -bottom-40 -right-24 size-[28rem] rounded-full" style="background: radial-gradient(closest-side, rgb(109 139 255 / 0.14), transparent)"></div>

            <a href="{{ route('home') }}" class="relative flex items-center gap-2.5">
                <img src="{{ asset('home/img/logo.png') }}" alt="" class="h-8 w-auto">
                <span class="text-base font-semibold tracking-tight">VTAPP <span class="font-normal text-white/50">Admin</span></span>
            </a>

            <div class="relative my-auto max-w-md">
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-white/45">Control centre</p>
                <h2 class="mt-4 text-3xl font-semibold leading-tight tracking-tight xl:text-4xl">Manage enquiries, projects and communications in one place.</h2>
                <ul class="mt-8 space-y-3.5 text-sm text-white/70">
                    <li class="flex items-center gap-3"><i class="icon icon-chat-square-text text-[#8ea1ff]"></i> Reply to website enquiries with rich, branded emails</li>
                    <li class="flex items-center gap-3"><i class="icon icon-kanban text-[#8ea1ff]"></i> Publish projects and client reviews to the website</li>
                    <li class="flex items-center gap-3"><i class="icon icon-graph-up text-[#8ea1ff]"></i> Track visits to the website and portfolio</li>
                </ul>
            </div>

            <p class="relative text-xs text-white/40">&copy; {{ date('Y') }} Virtual Tech Applications. Authorised personnel only.</p>
        </aside>

        {{-- Form column --}}
        <main class="relative flex flex-col px-5 py-6 sm:px-10">
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2 lg:invisible">
                    <x-site.logo class="h-7 w-auto" />
                    <span class="text-sm font-semibold tracking-tight">VTAPP <span class="font-normal text-subtle">Admin</span></span>
                </a>
                <x-site.theme-switch />
            </div>

            <div class="mx-auto flex w-full max-w-sm flex-1 flex-col justify-center py-10">
                {{ $slot }}
            </div>

            <p class="text-center text-xs text-subtle">
                <a href="{{ route('home') }}" class="hover:text-fg"><i class="icon icon-arrow-left" aria-hidden="true"></i> Back to vtapp.com.ng</a>
            </p>
        </main>
    </div>

    @foreach (['success' => 'success', 'error' => 'error'] as $key => $type)
        @if (session()->has($key) && is_string(session($key)))
            <span hidden data-flash="{{ session($key) }}" data-flash-type="{{ $type }}"></span>
        @endif
    @endforeach

    @livewireScriptConfig
</body>

</html>
