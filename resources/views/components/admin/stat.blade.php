{{-- Metric card. --}}
@props(['label', 'value', 'icon' => null, 'hint' => null, 'href' => null, 'tone' => 'accent'])

@php
    $tones = [
        'accent' => 'bg-accent-soft text-accent',
        'green' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
        'amber' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400',
        'violet' => 'bg-violet-500/10 text-violet-600 dark:text-violet-400',
        'rose' => 'bg-rose-500/10 text-rose-600 dark:text-rose-400',
        'sky' => 'bg-sky-500/10 text-sky-600 dark:text-sky-400',
    ];
    $tag = $href ? 'a' : 'div';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" wire:navigate @endif {{ $attributes->merge(['class' => 'stat block' . ($href ? ' transition-colors hover:border-line-strong' : '')]) }}>
    <div class="flex items-start justify-between gap-3">
        <p class="stat-label">{{ $label }}</p>
        @if ($icon)
            <span class="flex size-9 shrink-0 items-center justify-center rounded-lg {{ $tones[$tone] ?? $tones['accent'] }}">
                <i class="icon {{ $icon }}" aria-hidden="true"></i>
            </span>
        @endif
    </div>
    <p class="stat-value">{{ is_numeric($value) ? number_format($value) : $value }}</p>
    @if ($hint || isset($footer))
        <p class="mt-1 text-xs text-subtle">{{ $hint }}{{ $footer ?? '' }}</p>
    @endif
</{{ $tag }}>
