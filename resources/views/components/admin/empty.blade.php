{{-- Empty state. --}}
@props(['icon' => 'icon-inbox', 'title' => 'Nothing here yet', 'text' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center px-6 py-16 text-center']) }}>
    <span class="flex size-12 items-center justify-center rounded-xl border border-line bg-surface text-xl text-subtle">
        <i class="icon {{ $icon }}" aria-hidden="true"></i>
    </span>
    <p class="mt-4 text-sm font-medium text-fg">{{ $title }}</p>
    @if ($text)
        <p class="mt-1 max-w-sm text-sm text-muted">{{ $text }}</p>
    @endif
    @if (trim($slot))
        <div class="mt-5">{{ $slot }}</div>
    @endif
</div>
