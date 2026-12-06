{{--
    Project create/edit form body. Included from the ProjectCreate / ProjectEdit Livewire views:
    @include('components.admin.project-form', ['editing' => bool])
    Uses the component's public properties (title, slug, featured_image, …) as view variables.
--}}
@php
    $galleryModel = $editing ? 'new_gallery_images' : 'gallery_images';
    $newGallery = $editing ? $new_gallery_images : $gallery_images;
    $removeNewGallery = $editing ? 'removeNewGalleryImage' : 'removeGalleryImage';
    $hasNewFeatured = $featured_image && method_exists($featured_image, 'temporaryUrl');
    $savedFeatured = $editing ? $project->featured_image_url : null;
@endphp

<form wire:submit="save" class="grid gap-4 lg:grid-cols-3" novalidate>
    <div class="space-y-4 lg:col-span-2">
        {{-- Basics --}}
        <section class="card" aria-labelledby="sec-basics">
            <header class="border-b border-line px-5 py-4 sm:px-6">
                <h2 id="sec-basics" class="text-sm font-semibold text-fg">Basics</h2>
                <p class="text-xs text-subtle">Title, category and the short summary shown on project cards.</p>
            </header>
            <div class="space-y-5 p-5 sm:p-6">
                <div>
                    <label class="field-label" for="title">Title</label>
                    <input id="title" type="text" wire:model.blur="title" class="field" placeholder="e.g. Geezerz FC" maxlength="255" autofocus>
                    @error('title') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="field-label" for="slug">Slug</label>
                        <div class="flex gap-2">
                            <input id="slug" type="text" wire:model.blur="slug" class="field font-mono" placeholder="geezerz-fc" maxlength="255">
                            <button type="button" class="btn btn-secondary shrink-0 px-3" wire:click="generateSlug" title="Generate from title"><i class="icon icon-arrow-repeat" aria-hidden="true"></i><span class="sr-only">Generate from title</span></button>
                        </div>
                        <span class="field-hint">Lowercase letters, numbers and dashes. Generated from the title if left empty.</span>
                        @error('slug') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="field-label" for="category">Category</label>
                        <select id="category" wire:model="category" class="field">
                            @foreach ($categories as $value => $label)
                                <option value="{{ $value }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="field-label" for="technologies">Technologies &amp; platforms</label>
                    <input id="technologies" type="text" wire:model.blur="technologies" class="field" placeholder="Laravel, Livewire, Web, iOS & Android">
                    <span class="field-hint">Comma separated. Platform tags such as <em>Web</em>, <em>iOS &amp; Android</em>, <em>Windows / macOS / Linux</em> or <em>All platforms</em> set the platform icons on the website.</span>
                    @error('technologies') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div>
                    <div class="flex items-baseline justify-between">
                        <label class="field-label" for="short_description">Short description</label>
                        <span class="text-xs tabular-nums text-subtle" x-data x-text="($wire.short_description || '').length + ' / 500'"></span>
                    </div>
                    <textarea id="short_description" wire:model.blur="short_description" rows="3" maxlength="500" class="field" placeholder="One or two sentences for the project card."></textarea>
                    @error('short_description') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>
        </section>

        {{-- Description --}}
        <section class="card" aria-labelledby="sec-description">
            <header class="border-b border-line px-5 py-4 sm:px-6">
                <h2 id="sec-description" class="text-sm font-semibold text-fg">Full description</h2>
                <p class="text-xs text-subtle">Shown in the project details modal on the website.</p>
            </header>
            <div class="p-5 sm:p-6">
                <textarea id="full_description" wire:model.blur="full_description" rows="14" class="field font-mono text-[0.8125rem] leading-relaxed"
                    placeholder="Overview paragraph…&#10;&#10;Key features&#10;- First feature&#10;- Second feature"></textarea>
                <div class="mt-2 grid gap-1 text-xs text-subtle sm:grid-cols-3">
                    <span><i class="icon icon-paragraph mr-1" aria-hidden="true"></i> Blank line starts a new paragraph</span>
                    <span><i class="icon icon-list-ul mr-1" aria-hidden="true"></i> Lines starting with "- " become a list</span>
                    <span><i class="icon icon-type-h3 mr-1" aria-hidden="true"></i> A line just above a list is its heading</span>
                </div>
                @error('full_description') <span class="field-error">{{ $message }}</span> @enderror
            </div>
        </section>

        {{-- Links --}}
        <section class="card" aria-labelledby="sec-links">
            <header class="border-b border-line px-5 py-4 sm:px-6">
                <h2 id="sec-links" class="text-sm font-semibold text-fg">Links</h2>
            </header>
            <div class="grid gap-5 p-5 sm:p-6 md:grid-cols-3">
                @foreach ([
                    'live_url' => ['Live site', 'icon-globe2', 'https://example.com'],
                    'github_url' => ['Source code', 'icon-github', 'https://github.com/…'],
                    'video_url' => ['Demo video', 'icon-play-circle', 'https://youtube.com/…'],
                ] as $field => [$label, $icon, $placeholder])
                    <div>
                        <label class="field-label" for="{{ $field }}"><i class="icon {{ $icon }} mr-1 text-subtle" aria-hidden="true"></i> {{ $label }}</label>
                        <input id="{{ $field }}" type="url" wire:model.blur="{{ $field }}" class="field" placeholder="{{ $placeholder }}">
                        @error($field) <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Advanced --}}
        <details class="card group" @if ($errors->has('gradient_color') || $errors->has('guide_content')) open @endif>
            <summary class="flex cursor-pointer list-none items-center justify-between px-5 py-4 sm:px-6">
                <span>
                    <span class="block text-sm font-semibold text-fg">Advanced</span>
                    <span class="block text-xs text-subtle">Legacy accent colour and an optional guide.</span>
                </span>
                <i class="icon icon-chevron-down text-subtle transition-transform group-open:rotate-180" aria-hidden="true"></i>
            </summary>
            <div class="space-y-5 border-t border-line p-5 sm:p-6">
                <div>
                    <label class="field-label" for="gradient_color">Accent gradient</label>
                    <select id="gradient_color" wire:model="gradient_color" class="field sm:max-w-xs">
                        @foreach ($gradientOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <span class="field-hint">Not used by the current website design; kept for compatibility.</span>
                    @error('gradient_color') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="field-label" for="guide_content">Guide / notes</label>
                    <textarea id="guide_content" wire:model.blur="guide_content" rows="5" class="field" placeholder="Optional setup guide or internal notes."></textarea>
                    @error('guide_content') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>
        </details>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-4 lg:sticky lg:top-24 lg:self-start">
        {{-- Visibility & order --}}
        <section class="card" aria-labelledby="sec-visibility">
            <header class="border-b border-line px-5 py-4">
                <h2 id="sec-visibility" class="text-sm font-semibold text-fg">Visibility &amp; order</h2>
            </header>
            <div class="space-y-4 p-5">
                <div>
                    <label class="toggle"><input type="checkbox" wire:model="is_active"><span></span> Active</label>
                    <p class="ml-12 mt-0.5 text-xs text-subtle">Hidden everywhere on the website when off.</p>
                </div>
                <label class="toggle"><input type="checkbox" wire:model="show_on_homepage"><span></span> Homepage carousel</label>
                <label class="toggle"><input type="checkbox" wire:model="show_on_portfolio"><span></span> Portfolio page</label>
                <div class="border-t border-line pt-4">
                    <label class="field-label" for="display_order">Display order</label>
                    <input id="display_order" type="number" min="0" step="1" wire:model="display_order" class="field w-28">
                    <span class="field-hint">Lower numbers appear first.</span>
                    @error('display_order') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="flex gap-2 rounded-b-xl border-t border-line bg-surface/60 p-4">
                <a href="{{ route('admin.projects.index') }}" wire:navigate class="btn btn-secondary flex-1">Cancel</a>
                <button type="submit" class="btn btn-primary flex-1" wire:loading.attr="disabled" wire:target="save, featured_image, {{ $galleryModel }}">
                    <i class="icon icon-check2" wire:loading.remove wire:target="save" aria-hidden="true"></i>
                    <i class="icon icon-arrow-repeat animate-spin" wire:loading wire:target="save" aria-hidden="true"></i>
                    {{ $editing ? 'Save changes' : 'Create project' }}
                </button>
            </div>
        </section>

        {{-- Featured image --}}
        <section class="card" aria-labelledby="sec-featured">
            <header class="border-b border-line px-5 py-4">
                <h2 id="sec-featured" class="text-sm font-semibold text-fg">Preview image</h2>
                <p class="text-xs text-subtle">Shown on cards and in the details modal. 16:10 works best.</p>
            </header>
            <div class="p-5">
                @if ($hasNewFeatured || $savedFeatured)
                    <div class="overflow-hidden rounded-lg border border-line bg-surface">
                        <img src="{{ $hasNewFeatured ? $featured_image->temporaryUrl() : $savedFeatured }}" alt="" class="aspect-[16/10] w-full object-cover object-top">
                    </div>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        @if ($hasNewFeatured)
                            <span class="badge badge-accent">New image, saved on submit</span>
                            <button type="button" class="btn btn-ghost btn-sm ml-auto" wire:click="{{ $editing ? 'clearNewFeaturedImage' : 'removeFeaturedImage' }}"><i class="icon icon-x-lg" aria-hidden="true"></i> Discard</button>
                        @else
                            <label class="btn btn-secondary btn-sm cursor-pointer">
                                <i class="icon icon-arrow-repeat" aria-hidden="true"></i> Replace
                                <input type="file" wire:model="featured_image" accept="image/*" class="sr-only">
                            </label>
                            <button type="button" class="btn btn-ghost btn-sm text-red-600 dark:text-red-400" wire:click="removeFeaturedImage" wire:confirm="Remove the preview image from this project?"><i class="icon icon-trash3" aria-hidden="true"></i> Remove</button>
                        @endif
                    </div>
                @else
                    <label class="flex aspect-[16/10] cursor-pointer flex-col items-center justify-center gap-1.5 rounded-lg border border-dashed border-line-strong text-center text-sm text-muted transition-colors hover:border-accent hover:text-fg">
                        <span wire:loading.remove wire:target="featured_image"><i class="icon icon-image text-2xl text-subtle" aria-hidden="true"></i></span>
                        <span wire:loading.remove wire:target="featured_image">Choose an image</span>
                        <span wire:loading wire:target="featured_image"><i class="icon icon-arrow-repeat animate-spin" aria-hidden="true"></i> Uploading…</span>
                        <span class="text-xs text-subtle">JPG, PNG or WebP, up to 4 MB</span>
                        <input type="file" wire:model="featured_image" accept="image/*" class="sr-only">
                    </label>
                @endif
                @error('featured_image') <span class="field-error">{{ $message }}</span> @enderror
            </div>
        </section>

        {{-- Gallery --}}
        <section class="card" aria-labelledby="sec-gallery">
            <header class="border-b border-line px-5 py-4">
                <h2 id="sec-gallery" class="text-sm font-semibold text-fg">Gallery</h2>
                <p class="text-xs text-subtle">Optional extra screenshots.</p>
            </header>
            <div class="space-y-4 p-5">
                @if ($editing && $existingImages->count())
                    <div class="grid grid-cols-3 gap-2">
                        @foreach ($existingImages as $image)
                            <div class="group relative overflow-hidden rounded-md border border-line bg-surface" wire:key="img-{{ $image->id }}">
                                <img src="{{ $image->image_url }}" alt="{{ $image->alt_text }}" loading="lazy" class="aspect-square w-full object-cover">
                                @if ($image->is_primary)
                                    <span class="badge badge-accent absolute left-1 top-1 px-1.5 text-[0.625rem]">Primary</span>
                                @endif
                                <div class="absolute inset-x-0 bottom-0 flex justify-end gap-1 bg-ink/70 p-1 opacity-0 transition-opacity group-hover:opacity-100 group-focus-within:opacity-100">
                                    @unless ($image->is_primary)
                                        <button type="button" class="flex size-6 items-center justify-center rounded text-xs text-white hover:bg-white/20" wire:click="setAsPrimary({{ $image->id }})" title="Set as primary"><i class="icon icon-star" aria-hidden="true"></i></button>
                                    @endunless
                                    <button type="button" class="flex size-6 items-center justify-center rounded text-xs text-white hover:bg-red-500/80" wire:click="removeExistingImage({{ $image->id }})" wire:confirm="Remove this image?" title="Remove"><i class="icon icon-trash3" aria-hidden="true"></i></button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($newGallery)
                    <div class="grid grid-cols-3 gap-2">
                        @foreach ($newGallery as $index => $image)
                            @if (method_exists($image, 'temporaryUrl'))
                                <div class="relative overflow-hidden rounded-md border border-accent/40 bg-surface" wire:key="new-img-{{ $index }}">
                                    <img src="{{ $image->temporaryUrl() }}" alt="" class="aspect-square w-full object-cover">
                                    <button type="button" class="absolute right-1 top-1 flex size-6 items-center justify-center rounded bg-ink/70 text-xs text-white hover:bg-red-500/80" wire:click="{{ $removeNewGallery }}({{ $index }})" title="Remove"><i class="icon icon-x-lg" aria-hidden="true"></i></button>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif

                <label class="flex cursor-pointer items-center justify-center gap-2 rounded-lg border border-dashed border-line-strong px-4 py-3 text-sm text-muted transition-colors hover:border-accent hover:text-fg">
                    <span wire:loading.remove wire:target="{{ $galleryModel }}"><i class="icon icon-images" aria-hidden="true"></i> Add images</span>
                    <span wire:loading wire:target="{{ $galleryModel }}"><i class="icon icon-arrow-repeat animate-spin" aria-hidden="true"></i> Uploading…</span>
                    <input type="file" wire:model="{{ $galleryModel }}" accept="image/*" multiple class="sr-only">
                </label>
                <span class="field-hint">Choosing files again replaces the new (unsaved) selection.</span>
                @error($galleryModel . '.*') <span class="field-error">{{ $message }}</span> @enderror
            </div>
        </section>
    </div>
</form>
