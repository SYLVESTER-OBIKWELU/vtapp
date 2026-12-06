{{--
    Shared review form for ReviewCreate and ReviewEdit (fields bind to the parent Livewire component).
    $upload: new TemporaryUploadedFile|null; $existing: stored reviewer_image path (edit only).
--}}
@props(['rating' => 5, 'upload' => null, 'existing' => null, 'removeUpload' => 'removeImage', 'gradientOptions' => [], 'submitLabel' => 'Save review', 'name' => ''])

<form wire:submit="save" class="grid gap-4 lg:grid-cols-3" novalidate>
    <div class="space-y-4 lg:col-span-2">
        {{-- Review --}}
        <section class="card p-5 sm:p-6">
            <h2 class="text-sm font-semibold text-fg">Review</h2>
            <p class="mt-0.5 text-xs text-subtle">What the client said, as it appears on the website.</p>

            <div class="mt-5 space-y-5">
                <div>
                    <span class="field-label">Rating</span>
                    <div class="flex items-center gap-1" role="radiogroup" aria-label="Rating">
                        @for ($i = 1; $i <= 5; $i++)
                            <button type="button" wire:click="setRating({{ $i }})" role="radio" aria-checked="{{ $rating == $i ? 'true' : 'false' }}"
                                class="flex size-9 items-center justify-center rounded-md text-xl transition-colors hover:bg-surface {{ $i <= $rating ? 'text-amber-500' : 'text-line-strong hover:text-amber-400' }}"
                                title="{{ $i }} {{ \Illuminate\Support\Str::plural('star', $i) }}">
                                <i class="icon {{ $i <= $rating ? 'icon-star-fill' : 'icon-star' }}" aria-hidden="true"></i>
                            </button>
                        @endfor
                        <span class="ml-2 text-sm text-muted">{{ $rating }} / 5</span>
                    </div>
                    @error('rating') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="field-label" for="review_text">Testimonial</label>
                    <textarea id="review_text" wire:model="review_text" rows="7" class="field" placeholder="Working with VTAPP was…"></textarea>
                    @error('review_text') <span class="field-error">{{ $message }}</span> @else <span class="field-hint">At least 10 characters.</span> @enderror
                </div>
            </div>
        </section>

        {{-- Reviewer --}}
        <section class="card p-5 sm:p-6">
            <h2 class="text-sm font-semibold text-fg">Reviewer</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                <div>
                    <label class="field-label" for="reviewer_name">Name</label>
                    <input id="reviewer_name" type="text" wire:model="reviewer_name" class="field" autocomplete="off">
                    @error('reviewer_name') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="field-label" for="reviewer_title">Job title</label>
                    <input id="reviewer_title" type="text" wire:model="reviewer_title" class="field" placeholder="e.g. Founder">
                    @error('reviewer_title') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="field-label" for="company_name">Company</label>
                    <input id="company_name" type="text" wire:model="company_name" class="field">
                    @error('company_name') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="field-label" for="company_tagline">Company tagline</label>
                    <input id="company_tagline" type="text" wire:model="company_tagline" class="field">
                    @error('company_tagline') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label class="field-label" for="company_website">Company website</label>
                    <input id="company_website" type="url" wire:model="company_website" class="field" placeholder="https://">
                    @error('company_website') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>
        </section>
    </div>

    <div class="space-y-4">
        {{-- Photo --}}
        <section class="card p-5">
            <h2 class="text-sm font-semibold text-fg">Photo</h2>
            <div class="mt-4 flex items-center gap-4">
                @if ($upload && method_exists($upload, 'temporaryUrl'))
                    <img src="{{ $upload->temporaryUrl() }}" alt="" class="size-16 shrink-0 rounded-full border border-line object-cover">
                    <button type="button" class="btn btn-ghost btn-sm" wire:click="{{ $removeUpload }}"><i class="icon icon-x-lg" aria-hidden="true"></i> Remove</button>
                @elseif ($existing)
                    <x-admin.review-avatar :path="$existing" :name="$name" size="size-16 text-xl" />
                    <button type="button" class="btn btn-ghost btn-sm" wire:click="removeExistingImage" wire:confirm="Remove this photo?"><i class="icon icon-trash3" aria-hidden="true"></i> Remove</button>
                @else
                    <x-admin.review-avatar :name="$name" size="size-16 text-xl" />
                    <span class="text-xs text-subtle">No photo: the initial is shown instead.</span>
                @endif
            </div>
            <label class="mt-4 flex cursor-pointer flex-col items-center justify-center gap-1 rounded-lg border border-dashed border-line-strong px-4 py-5 text-sm text-muted transition-colors hover:border-accent hover:text-fg">
                <span wire:loading.remove wire:target="reviewer_image"><i class="icon icon-upload mr-1" aria-hidden="true"></i> {{ $upload || $existing ? 'Replace photo' : 'Upload photo' }}</span>
                <span wire:loading wire:target="reviewer_image"><i class="icon icon-arrow-repeat mr-1 animate-spin" aria-hidden="true"></i> Uploading…</span>
                <span class="text-xs text-subtle">Square image, up to 2 MB</span>
                <input type="file" wire:model="reviewer_image" accept="image/*" class="sr-only">
            </label>
            @error('reviewer_image') <span class="field-error">{{ $message }}</span> @enderror
        </section>

        {{-- Visibility --}}
        <section class="card space-y-4 p-5">
            <h2 class="text-sm font-semibold text-fg">Visibility</h2>
            <label class="toggle"><input type="checkbox" wire:model="is_active"><span></span> Show on website</label>
            <label class="toggle"><input type="checkbox" wire:model="is_featured"><span></span> Featured review</label>
            <div>
                <label class="field-label" for="display_order">Display order</label>
                <input id="display_order" type="number" min="0" wire:model="display_order" class="field">
                @error('display_order') <span class="field-error">{{ $message }}</span> @else <span class="field-hint">Lower numbers appear first.</span> @enderror
            </div>
            <details class="group rounded-lg border border-line">
                <summary class="flex cursor-pointer list-none items-center justify-between px-3.5 py-2.5 text-sm font-medium text-muted">
                    Advanced
                    <i class="icon icon-chevron-down text-xs transition-transform group-open:rotate-180" aria-hidden="true"></i>
                </summary>
                <div class="border-t border-line px-3.5 py-3">
                    <label class="field-label" for="gradient_color">Legacy accent colour</label>
                    <select id="gradient_color" wire:model="gradient_color" class="field">
                        @foreach ($gradientOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <span class="field-hint">Not used by the current website design.</span>
                    @error('gradient_color') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </details>
        </section>

        <div class="flex gap-2">
            <a href="{{ route('admin.reviews.index') }}" wire:navigate class="btn btn-secondary flex-1">Cancel</a>
            <button type="submit" class="btn btn-primary flex-1" wire:loading.attr="disabled" wire:target="save,reviewer_image">
                <i class="icon icon-check2" wire:loading.remove wire:target="save" aria-hidden="true"></i>
                <i class="icon icon-arrow-repeat animate-spin" wire:loading wire:target="save" aria-hidden="true"></i>
                {{ $submitLabel }}
            </button>
        </div>
    </div>
</form>
