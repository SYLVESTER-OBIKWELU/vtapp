{{-- Password field with show/hide toggle. Pass wire:model, id, autocomplete, etc. --}}
@props(['label' => 'Password', 'id', 'name' => null])

@php $field = $name ?? $attributes->wire('model')->value(); @endphp

<div x-data="{ show: false }">
    @isset($labelAside)
        <div class="mb-1.5 flex items-center justify-between gap-3">
            <label class="field-label mb-0" for="{{ $id }}">{{ $label }}</label>
            {{ $labelAside }}
        </div>
    @else
        <label class="field-label" for="{{ $id }}">{{ $label }}</label>
    @endisset
    <div class="relative">
        <input id="{{ $id }}" x-bind:type="show ? 'text' : 'password'" type="password" required
            {{ $attributes->merge(['class' => 'field pr-11' . ($errors->has($field) ? ' border-red-500 focus:border-red-500 focus:ring-red-500/20' : '')]) }}
            @error($field) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>
        <button type="button" x-on:click="show = !show" class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-subtle transition-colors hover:text-fg"
            x-bind:aria-label="show ? 'Hide password' : 'Show password'" x-bind:aria-pressed="show.toString()">
            <i class="icon" x-bind:class="show ? 'icon-eye-slash' : 'icon-eye'" aria-hidden="true"></i>
        </button>
    </div>
    @error($field) <span id="{{ $id }}-error" class="field-error">{{ $message }}</span> @enderror
</div>
