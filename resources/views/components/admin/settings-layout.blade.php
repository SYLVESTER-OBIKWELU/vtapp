{{-- Settings shell: page header, section nav and a content card. --}}
@props(['heading', 'subheading' => null])

@php
    $sections = [
        ['Profile', route('settings.profile'), 'icon-person', request()->routeIs('settings.profile')],
        ['Password', route('settings.password'), 'icon-shield-lock', request()->routeIs('settings.password')],
        ['Appearance', route('settings.appearance'), 'icon-circle-half', request()->routeIs('settings.appearance')],
    ];
@endphp

<div>
    <x-admin.page-header title="Settings" subtitle="Manage your profile, password and how the panel looks." />

    <div class="grid gap-6 lg:grid-cols-[13rem_1fr]">
        <nav aria-label="Settings sections" class="flex gap-1 overflow-x-auto lg:flex-col">
            @foreach ($sections as [$label, $href, $icon, $active])
                <a href="{{ $href }}" wire:navigate @if ($active) aria-current="page" @endif
                    @class([
                        'flex shrink-0 items-center gap-2.5 rounded-lg px-3 py-2 text-sm font-medium transition-colors',
                        'bg-raised text-fg shadow-sm ring-1 ring-line' => $active,
                        'text-muted hover:bg-raised/70 hover:text-fg' => ! $active,
                    ])>
                    <i class="icon {{ $icon }} {{ $active ? 'text-accent' : 'text-subtle' }}" aria-hidden="true"></i> {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="min-w-0 space-y-6">
            <section class="card">
                <div class="border-b border-line px-5 py-4 sm:px-6">
                    <h2 class="text-base font-semibold text-fg">{{ $heading }}</h2>
                    @if ($subheading)
                        <p class="mt-0.5 text-sm text-muted">{{ $subheading }}</p>
                    @endif
                </div>
                <div class="px-5 py-6 sm:px-6">
                    {{ $slot }}
                </div>
            </section>

            {{ $after ?? '' }}
        </div>
    </div>
</div>
