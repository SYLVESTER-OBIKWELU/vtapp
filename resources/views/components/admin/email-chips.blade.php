{{-- Multi-email input bound to an array property: <x-admin.email-chips wire:model="to" placeholder="Add email…" /> --}}
@props(['placeholder' => 'Type an email and press Enter'])

@php $model = $attributes->wire('model')->value(); @endphp

<div x-data="emailChips($wire.entangle('{{ $model }}'))" x-on:click="$refs.input.focus()" {{ $attributes->whereDoesntStartWith('wire:model')->merge(['class' => 'chips cursor-text']) }}>
    <template x-for="(email, i) in (emails || [])" :key="email">
        <span class="chip" :class="valid(email) ? '' : 'chip-invalid'" :title="valid(email) ? email : 'Invalid email address'">
            <span class="truncate" x-text="email"></span>
            <button type="button" class="flex size-4 items-center justify-center rounded text-subtle hover:bg-line hover:text-fg" x-on:click.stop="remove(i)" :aria-label="'Remove ' + email">
                <i class="bi bi-x" aria-hidden="true"></i>
            </button>
        </span>
    </template>
    <input type="email" x-ref="input" x-model="draft" x-on:keydown="keydown($event)" x-on:paste="paste($event)" x-on:blur="commit()"
        :placeholder="(emails || []).length ? '' : @js($placeholder)" autocomplete="off" multiple>
</div>
