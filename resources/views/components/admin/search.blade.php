{{-- Search input; pass wire:model.live.debounce.300ms="search". --}}
@props(['placeholder' => 'Search…'])

<label class="relative block w-full sm:max-w-xs">
    <span class="sr-only">{{ $placeholder }}</span>
    <i class="bi bi-search pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-sm text-subtle" aria-hidden="true"></i>
    <input type="search" {{ $attributes->merge(['class' => 'field field-sm pl-9', 'placeholder' => $placeholder, 'autocomplete' => 'off']) }}>
</label>
