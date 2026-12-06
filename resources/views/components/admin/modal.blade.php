{{--
    Livewire-driven modal. Render with :show="$flag" and pass the component method
    that closes it, e.g. <x-admin.modal :show="$showEdit" close="closeEdit" title="Edit">.
--}}
@props(['show' => false, 'close' => null, 'title' => null, 'subtitle' => null, 'width' => 'max-w-2xl'])

@if ($show)
    <div class="adm-modal" role="dialog" aria-modal="true" @if ($title) aria-label="{{ $title }}" @endif
        x-data="{
            init() {
                document.documentElement.style.overflow = 'hidden';
                this.$nextTick(() => this.$el.querySelector('[autofocus], input:not([type=hidden]):not([type=file]), textarea, select')?.focus());
            },
            destroy() { document.documentElement.style.overflow = ''; },
        }"
        @if ($close) x-on:keydown.escape.window="$wire.{{ $close }}()" x-on:click.self="$wire.{{ $close }}()" @endif>
        <div {{ $attributes->merge(['class' => "adm-modal-panel my-auto $width"]) }}>
            @if ($title)
                <div class="flex items-start justify-between gap-4 border-b border-line px-5 py-4 sm:px-6">
                    <div class="min-w-0">
                        <h2 class="text-lg font-semibold text-fg">{{ $title }}</h2>
                        @if ($subtitle)
                            <p class="mt-0.5 truncate text-sm text-muted">{{ $subtitle }}</p>
                        @endif
                    </div>
                    @if ($close)
                        <button type="button" class="icon-btn -mr-2" wire:click="{{ $close }}" aria-label="Close"><i class="icon icon-x-lg" aria-hidden="true"></i></button>
                    @endif
                </div>
            @endif
            <div class="px-5 py-5 sm:px-6">{{ $slot }}</div>
            @isset($footer)
                <div class="flex flex-wrap items-center justify-end gap-2 border-t border-line bg-surface/60 px-5 py-4 sm:px-6 rounded-b-2xl">{{ $footer }}</div>
            @endisset
        </div>
    </div>
@endif
