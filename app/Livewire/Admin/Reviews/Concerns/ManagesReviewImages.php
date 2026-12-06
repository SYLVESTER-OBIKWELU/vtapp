<?php

namespace App\Livewire\Admin\Reviews\Concerns;

use Illuminate\Support\Facades\Storage;

/**
 * Reviewer images can be uploads on the public disk ("reviews/abc.jpg") or bundled
 * files / URLs ("/home/img/...", "https://..."). Only uploads are ever deleted.
 */
trait ManagesReviewImages
{
    protected function isStoredImage(?string $path): bool
    {
        return $path !== null && $path !== ''
            && ! str_starts_with($path, '/')
            && ! preg_match('#^https?://#i', $path);
    }

    protected function deleteStoredImage(?string $path): void
    {
        if ($this->isStoredImage($path) && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
