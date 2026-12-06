{{-- Search input; pass wire:model.live.debounce.300ms="search". Shows a spinner while results load. --}}
@props(['placeholder' => 'Search…'])

@php $model = $attributes->wire('model')->value(); @endphp

<label class="relative block w-full sm:max-w-xs">
    <span class="sr-only">{{ $placeholder }}</span>
    <i class="icon icon-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-subtle" aria-hidden="true"></i>
    <input type="search" {{ $attributes->merge(['class' => 'field field-sm pl-9 pr-9', 'placeholder' => $placeholder, 'autocomplete' => 'off']) }}>
    @if ($model)
        <span wire:loading.delay wire:target="{{ $model }}" class="pointer-events-none absolute right-3 top-1/2 -mt-[7px]" aria-hidden="true">
            <span class="spinner spinner-sm" style="--spin: var(--accent)"></span>
        </span>
    @endif
</label>
