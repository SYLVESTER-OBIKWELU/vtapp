{{-- Controls for a [data-carousel] track: position counter and prev/next chevrons (hidden when everything fits). --}}
@props(['label' => 'items'])
<div {{ $attributes->merge(['class' => 'flex items-center justify-between gap-4']) }}>
    <p class="text-sm text-muted" aria-live="polite">
        <span data-carousel-current>1</span> / <span data-carousel-total>1</span>
        <span class="sr-only">{{ $label }}</span>
    </p>
    <div class="flex items-center gap-2">
        <button type="button" data-carousel-prev aria-label="Previous"
            class="flex size-10 items-center justify-center rounded-full border border-line-strong bg-raised text-fg transition-colors hover:border-accent hover:text-accent disabled:pointer-events-none disabled:opacity-35">
            <i class="icon icon-chevron-left" aria-hidden="true"></i>
        </button>
        <button type="button" data-carousel-next aria-label="Next"
            class="flex size-10 items-center justify-center rounded-full border border-line-strong bg-raised text-fg transition-colors hover:border-accent hover:text-accent disabled:pointer-events-none disabled:opacity-35">
            <i class="icon icon-chevron-right" aria-hidden="true"></i>
        </button>
    </div>
</div>
