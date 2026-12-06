{{-- Shared project details modal and full-size image viewer, driven by site.js. --}}
<dialog id="project-modal" class="site-dialog" aria-labelledby="project-modal-title" data-lenis-prevent>
    <div class="relative">
        <button type="button" data-dialog-close aria-label="Close project details"
            class="absolute right-3 top-3 z-10 flex size-9 items-center justify-center rounded-full border border-white/15 bg-ink/80 text-white transition-colors hover:bg-ink">
            <i class="icon icon-x-lg" aria-hidden="true"></i>
        </button>
        <div data-project-modal-body></div>
    </div>
</dialog>

<dialog id="image-lightbox" class="site-lightbox" aria-label="Full project image" data-lenis-prevent>
    <button type="button" data-dialog-close aria-label="Close image"
        class="fixed right-4 top-4 z-10 flex size-10 items-center justify-center rounded-full border border-white/20 bg-black/60 text-white transition-colors hover:bg-black/80">
        <i class="icon icon-x-lg" aria-hidden="true"></i>
    </button>
    <div class="flex min-h-full items-start justify-center p-4 pt-16 sm:p-10 sm:pt-16" data-lightbox-frame>
        <img data-lightbox-img alt="" class="h-auto w-auto max-w-full rounded-lg shadow-2xl">
    </div>
</dialog>
