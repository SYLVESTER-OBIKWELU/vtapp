@props(['title' => null])

@php
    $user = auth()->user();
    $nav = [
        'Overview' => [
            ['Dashboard', route('dashboard'), 'icon-grid-1x2', request()->routeIs('dashboard')],
        ],
        // With an added mailbox selected, only its Inbox and Compose apply.
        'Inbox' => \App\Support\CurrentMailbox::isDefault() ? [
            ['Inbox', route('admin.inbox'), 'icon-envelope', request()->routeIs('admin.inbox') && request('folder') !== 'drafts', $inboxUnread ?? 0],
            ['Drafts', route('admin.inbox', ['folder' => 'drafts']), 'icon-pencil', request()->routeIs('admin.inbox') && request('folder') === 'drafts'],
            ['Website enquiries', route('messages'), 'icon-chat-square-text', request()->routeIs('messages'), $newMessages ?? 0],
            ['Compose', route('admin.compose'), 'icon-pencil-square', request()->routeIs('admin.compose')],
            ['Responses', route('responses'), 'icon-reply', request()->routeIs('responses')],
            ['Newsletter', route('newsletter'), 'icon-envelope-paper', request()->routeIs('newsletter')],
        ] : [
            ['Inbox', route('admin.inbox'), 'icon-envelope', request()->routeIs('admin.inbox') && request('folder') !== 'drafts', $inboxUnread ?? 0],
            ['Drafts', route('admin.inbox', ['folder' => 'drafts']), 'icon-pencil', request()->routeIs('admin.inbox') && request('folder') === 'drafts'],
            ['Compose', route('admin.compose'), 'icon-pencil-square', request()->routeIs('admin.compose')],
        ],
        'Analytics' => [
            ['Site visitors', route('visitors'), 'icon-graph-up', request()->routeIs('visitors')],
            ['Portfolio views', route('view_portfolio'), 'icon-person-badge', request()->routeIs('view_portfolio')],
        ],
        'Content' => [
            ['Projects', route('admin.projects.index'), 'icon-kanban', request()->routeIs('admin.projects.*')],
            ['Reviews', route('admin.reviews.index'), 'icon-star', request()->routeIs('admin.reviews.*')],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials.admin.head', ['title' => $title])
</head>

<body class="min-h-screen bg-surface text-fg antialiased">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[90] focus:rounded-md focus:bg-raised focus:px-4 focus:py-2 focus:text-sm">Skip to content</a>

    {{-- Sidebar --}}
    <aside class="adm-sidebar" aria-label="Admin navigation">
        <div class="adm-brand relative flex h-16 shrink-0 items-center justify-between px-5">
            <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-2.5" title="Dashboard">
                <img src="{{ asset('home/img/logo.png') }}" alt="" class="h-7 w-auto shrink-0">
                <span class="adm-collapse-hide whitespace-nowrap text-[0.9375rem] font-semibold tracking-tight">VTAPP <span class="font-normal text-white/50">Admin</span></span>
            </a>
            {{-- Desktop: collapse to an icon rail (remembered in this browser) --}}
            <button type="button" class="adm-collapse-toggle" data-sidebar-collapse aria-label="Collapse sidebar" title="Collapse sidebar">
                <i class="icon icon-chevron-left adm-collapse-hide" aria-hidden="true"></i>
                <i class="icon icon-chevron-right adm-collapse-show" aria-hidden="true"></i>
            </button>
            <button type="button" class="icon-btn text-white/70 hover:bg-white/10 hover:text-white lg:hidden" data-sidebar-close aria-label="Close navigation">
                <i class="icon icon-x-lg" aria-hidden="true"></i>
            </button>
        </div>

        <livewire:admin.mailbox-switcher :return-url="url()->full()" />

        <nav class="flex-1 overflow-y-auto px-3 pb-4">
            @foreach ($nav as $group => $items)
                <p class="adm-nav-label">{{ $group }}</p>
                <div class="space-y-0.5">
                    @foreach ($items as $item)
                        <x-admin.nav-item :href="$item[1]" :icon="$item[2]" :active="$item[3]" :count="$item[4] ?? null">{{ $item[0] }}</x-admin.nav-item>
                    @endforeach
                </div>
            @endforeach
        </nav>

        <div class="border-t border-white/[0.07] p-3">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="adm-nav-item" title="View website">
                <i class="icon icon-box-arrow-up-right" aria-hidden="true"></i> <span class="adm-nav-text">View website</span>
            </a>
            <a href="{{ route('settings.profile') }}" wire:navigate class="adm-nav-item" title="Settings" @if (request()->routeIs('settings.*')) aria-current="page" @endif>
                <i class="icon icon-gear" aria-hidden="true"></i> <span class="adm-nav-text">Settings</span>
            </a>
            <div class="adm-user mt-2 flex items-center gap-3 rounded-lg bg-white/[0.05] p-2.5" title="{{ $user->name }}">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-accent text-sm font-semibold text-white">{{ $user->initials() }}</span>
                <div class="adm-collapse-hide min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-white">{{ $user->name }}</p>
                    <p class="truncate text-xs text-white/50">{{ $user->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="adm-collapse-hide">
                    @csrf
                    <button type="submit" class="icon-btn text-white/60 hover:bg-white/10 hover:text-white" title="Sign out" aria-label="Sign out">
                        <i class="icon icon-box-arrow-right" aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>
    <div class="adm-scrim" aria-hidden="true"></div>

    <div class="adm-content lg:pl-68">
        {{-- Top bar --}}
        <header class="adm-topbar">
            <button type="button" class="icon-btn -ml-1 lg:hidden" data-sidebar-toggle aria-expanded="false" aria-label="Open navigation">
                <i class="icon icon-list text-xl" aria-hidden="true"></i>
            </button>
            <p class="truncate text-sm font-medium text-muted">{{ $title ?? 'Dashboard' }}</p>

            <div class="ml-auto flex items-center gap-2 sm:gap-3">
                <a href="{{ route('admin.compose') }}" wire:navigate class="btn btn-primary btn-sm hidden sm:inline-flex">
                    <i class="icon icon-pencil-square" aria-hidden="true"></i> Compose
                </a>
                <x-site.theme-switch />
            </div>
        </header>

        <main id="main" class="adm-main">
            {{ $slot }}
        </main>
    </div>

    @foreach (['success' => 'success', 'error' => 'error', 'message' => 'success'] as $key => $type)
        @if (session()->has($key) && is_string(session($key)))
            <span hidden data-flash="{{ session($key) }}" data-flash-type="{{ $type }}"></span>
        @endif
    @endforeach

    @livewireScriptConfig
</body>

</html>
