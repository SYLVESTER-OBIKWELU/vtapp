{{--
    Multi-email input bound to an array property:
    <x-admin.email-chips wire:model="to" placeholder="Add email…" suggest />
    With `suggest`, the Livewire component must use App\Livewire\Concerns\SuggestsEmails.
--}}
@props(['placeholder' => 'Type an email and press Enter', 'suggest' => false])

@php $model = $attributes->wire('model')->value(); @endphp

<div class="relative" x-data="emailChips($wire.entangle('{{ $model }}'), { suggest: @js((bool) $suggest) })" x-on:click.outside="close()">
    <div x-on:click="$refs.input.focus()" {{ $attributes->whereDoesntStartWith('wire:model')->merge(['class' => 'chips cursor-text']) }}>
        <template x-for="(email, i) in (emails || [])" :key="email">
            <span class="chip" :class="valid(email) ? '' : 'chip-invalid'" :title="valid(email) ? email : 'Invalid email address'">
                <span class="truncate" x-text="email"></span>
                <button type="button" class="flex size-4 items-center justify-center rounded text-subtle hover:bg-line hover:text-fg" x-on:click.stop="remove(i)" :aria-label="'Remove ' + email">
                    <i class="icon icon-x" aria-hidden="true"></i>
                </button>
            </span>
        </template>
        <input type="email" x-ref="input" x-model="draft" x-on:input="lookup()" x-on:keydown="keydown($event)" x-on:paste="paste($event)" x-on:blur="blur()"
            :placeholder="(emails || []).length ? '' : @js($placeholder)" autocomplete="off" multiple
            role="combobox" :aria-expanded="open" aria-autocomplete="list">
    </div>

    @if ($suggest)
        <ul x-show="open" x-cloak x-transition.opacity.duration.100ms role="listbox"
            class="absolute inset-x-0 top-full z-20 mt-1.5 max-h-72 overflow-y-auto rounded-lg border border-line bg-raised p-1 shadow-lg">
            <template x-for="(item, i) in suggestions" :key="item.email">
                <li role="option" :aria-selected="i === active"
                    x-on:mousedown.prevent="pick(item)" x-on:mouseenter="active = i"
                    class="flex cursor-pointer items-center gap-3 rounded-md px-3 py-2"
                    :class="i === active ? 'bg-accent-soft' : ''">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-surface text-xs font-semibold uppercase text-accent" x-text="(item.name || item.email).charAt(0)"></span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-medium text-fg" x-text="item.name || item.email"></span>
                        <span class="block truncate text-xs text-subtle" x-show="item.name" x-text="item.email"></span>
                    </span>
                    <span class="badge badge-neutral shrink-0" x-text="item.source"></span>
                </li>
            </template>
        </ul>
    @endif
</div>
