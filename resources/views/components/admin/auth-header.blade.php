{{-- Heading block for admin auth pages. --}}
@props(['title', 'description' => null, 'icon' => null])

<div {{ $attributes->merge(['class' => 'mb-8']) }}>
    @if ($icon)
        <span class="mb-5 flex size-11 items-center justify-center rounded-xl border border-line bg-surface text-lg text-accent">
            <i class="icon {{ $icon }}" aria-hidden="true"></i>
        </span>
    @endif
    <h1 class="text-2xl font-semibold tracking-tight text-fg">{{ $title }}</h1>
    @if ($description)
        <p class="mt-2 text-sm leading-relaxed text-muted">{{ $description }}</p>
    @endif
</div>
