{{-- Full-width submit button with a loading state for the given Livewire action. --}}
@props(['target', 'icon' => 'icon-arrow-right'])

<button type="submit" {{ $attributes->merge(['class' => 'btn btn-primary w-full py-3']) }} wire:loading.attr="disabled" wire:target="{{ $target }}">
    <span wire:loading.remove wire:target="{{ $target }}" class="inline-flex items-center gap-2">{{ $slot }} <i class="icon {{ $icon }}" aria-hidden="true"></i></span>
    <span wire:loading.inline-flex wire:target="{{ $target }}" class="items-center gap-2"><i class="icon icon-arrow-repeat animate-spin" aria-hidden="true"></i> Please wait…</span>
</button>
