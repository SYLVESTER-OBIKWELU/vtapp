{{--
    Rich text editor (Tiptap) bound to a Livewire property:
    <x-admin.editor wire:model="body" uploads placeholder="Write…" />
    With `uploads`, the Livewire component must use App\Livewire\Concerns\HandlesEditorImages.
--}}
@props(['placeholder' => 'Write your message…', 'uploads' => false, 'tall' => false])

@php $model = $attributes->wire('model')->value(); @endphp

<div x-data="richEditor($wire.entangle('{{ $model }}'), { placeholder: @js($placeholder), uploads: @js((bool) $uploads) })" {{ $attributes->whereDoesntStartWith('wire:model')->merge(['class' => 'rte']) }}>
    <div class="rte-toolbar" role="toolbar" aria-label="Formatting">
        <button type="button" class="rte-btn" x-on:click="run('toggleHeading', { level: 2 })" :aria-pressed="state.h2" title="Heading">H2</button>
        <button type="button" class="rte-btn" x-on:click="run('toggleHeading', { level: 3 })" :aria-pressed="state.h3" title="Subheading">H3</button>
        <span class="rte-sep"></span>
        <button type="button" class="rte-btn" x-on:click="run('toggleBold')" :aria-pressed="state.bold" title="Bold (Ctrl+B)"><i class="bi bi-type-bold"></i></button>
        <button type="button" class="rte-btn" x-on:click="run('toggleItalic')" :aria-pressed="state.italic" title="Italic (Ctrl+I)"><i class="bi bi-type-italic"></i></button>
        <button type="button" class="rte-btn" x-on:click="run('toggleUnderline')" :aria-pressed="state.underline" title="Underline (Ctrl+U)"><i class="bi bi-type-underline"></i></button>
        <button type="button" class="rte-btn" x-on:click="run('toggleStrike')" :aria-pressed="state.strike" title="Strikethrough"><i class="bi bi-type-strikethrough"></i></button>
        <span class="rte-sep"></span>
        <button type="button" class="rte-btn" x-on:click="run('toggleBulletList')" :aria-pressed="state.bullet" title="Bulleted list"><i class="bi bi-list-ul"></i></button>
        <button type="button" class="rte-btn" x-on:click="run('toggleOrderedList')" :aria-pressed="state.ordered" title="Numbered list"><i class="bi bi-list-ol"></i></button>
        <button type="button" class="rte-btn" x-on:click="run('toggleBlockquote')" :aria-pressed="state.quote" title="Quote"><i class="bi bi-quote"></i></button>
        <span class="rte-sep"></span>
        <button type="button" class="rte-btn" x-on:click="run('setTextAlign', 'left')" :aria-pressed="state.left" title="Align left"><i class="bi bi-text-left"></i></button>
        <button type="button" class="rte-btn" x-on:click="run('setTextAlign', 'center')" :aria-pressed="state.center" title="Align centre"><i class="bi bi-text-center"></i></button>
        <button type="button" class="rte-btn" x-on:click="run('setTextAlign', 'right')" :aria-pressed="state.right" title="Align right"><i class="bi bi-text-right"></i></button>
        <span class="rte-sep"></span>
        <button type="button" class="rte-btn" x-on:click="setLink()" :aria-pressed="state.link" title="Link"><i class="bi bi-link-45deg"></i></button>
        <button type="button" class="rte-btn" x-on:click="pickImage()" :disabled="uploading" title="Insert image">
            <i class="bi" :class="uploading ? 'bi-arrow-repeat animate-spin' : 'bi-image'"></i>
        </button>
        <button type="button" class="rte-btn" x-on:click="run('setHorizontalRule')" title="Divider"><i class="bi bi-hr"></i></button>
        <span class="ml-auto flex items-center gap-0.5">
            <button type="button" class="rte-btn" x-on:click="run('undo')" :disabled="!state.canUndo" title="Undo (Ctrl+Z)"><i class="bi bi-arrow-counterclockwise"></i></button>
            <button type="button" class="rte-btn" x-on:click="run('redo')" :disabled="!state.canRedo" title="Redo"><i class="bi bi-arrow-clockwise"></i></button>
        </span>
    </div>
    <div wire:ignore class="rte-content {{ $tall ? 'is-tall' : '' }}">
        <div x-ref="editor"></div>
    </div>
    @if ($uploads)
        <input type="file" accept="image/*" class="hidden" x-ref="file" x-on:change="uploadImage($event)">
    @endif
</div>
