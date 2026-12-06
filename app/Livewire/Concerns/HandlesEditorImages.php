<?php

namespace App\Livewire\Concerns;

use Livewire\WithFileUploads;

/**
 * Image uploads for the rich text editor (x-admin.editor with `uploads`).
 * The editor uploads into $editorImage, then calls storeEditorImage() for a public URL.
 */
trait HandlesEditorImages
{
    use WithFileUploads;

    public $editorImage;

    public function storeEditorImage(): ?string
    {
        $this->validate(['editorImage' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:4096']);

        $path = $this->editorImage->store('emails', 'public');
        $this->reset('editorImage');

        // Absolute URL: the image is shown inside emails.
        return url('storage/' . $path);
    }
}
