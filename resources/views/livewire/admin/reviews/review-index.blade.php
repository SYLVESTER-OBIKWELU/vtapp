<div>
    <x-admin.page-header title="Reviews" subtitle="Client testimonials shown on the website.">
        <x-slot:actions>
            <a href="{{ route('admin.reviews.create') }}" wire:navigate class="btn btn-primary"><i class="icon icon-plus-lg" aria-hidden="true"></i> New review</a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="mb-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <div class="seg self-start" role="group" aria-label="Filter reviews">
            @foreach (['' => ['All', $counts->total], 'active' => ['Active', $counts->active], 'inactive' => ['Hidden', $counts->inactive], 'featured' => ['Featured', $counts->featured]] as $value => [$label, $n])
                <button type="button" wire:click="$set('status', '{{ $value }}')" aria-pressed="{{ $status === $value ? 'true' : 'false' }}">
                    {{ $label }} <span class="ml-1 text-xs tabular-nums text-subtle">{{ (int) $n }}</span>
                </button>
            @endforeach
        </div>
        <div class="flex items-center gap-3">
            <x-admin.search wire:model.live.debounce.300ms="search" placeholder="Search name, company or text" />
            <label class="flex items-center gap-2 text-sm text-muted">
                <span class="whitespace-nowrap">Per page</span>
                <select wire:model.live="perPage" class="field field-sm w-20">
                    @foreach ([12, 24, 48] as $n)<option value="{{ $n }}">{{ $n }}</option>@endforeach
                </select>
            </label>
        </div>
    </div>

    <div wire:loading.delay.class="opacity-60" class="transition-opacity">
        @if ($reviews->count())
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($reviews as $review)
                    <article wire:key="review-{{ $review->id }}" @class(['card flex flex-col', 'opacity-70' => ! $review->is_active])>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-start gap-3">
                                <x-admin.review-avatar :path="$review->reviewer_image" :name="$review->reviewer_name" />
                                <div class="min-w-0 flex-1">
                                    <h2 class="truncate font-semibold text-fg">{{ $review->reviewer_name }}</h2>
                                    <p class="truncate text-xs text-muted">
                                        {{ collect([$review->reviewer_title, $review->company_name])->filter()->implode(' · ') ?: 'No title' }}
                                    </p>
                                </div>
                                <span class="badge badge-neutral tabular-nums" title="Display order">#{{ $review->display_order }}</span>
                            </div>

                            <x-admin.review-stars :rating="$review->rating" class="mt-4" />
                            <p class="mt-2 line-clamp-4 text-sm leading-relaxed text-muted">“{{ $review->review_text }}”</p>

                            <div class="mt-auto flex flex-wrap items-center gap-1.5 pt-4">
                                @if ($review->is_active)
                                    <span class="badge badge-green badge-dot">Active</span>
                                @else
                                    <span class="badge badge-neutral badge-dot">Hidden</span>
                                @endif
                                @if ($review->is_featured)
                                    <span class="badge badge-amber"><i class="icon icon-star-fill" aria-hidden="true"></i> Featured</span>
                                @endif
                                @if ($review->company_website)
                                    <a href="{{ $review->company_website }}" target="_blank" rel="noopener" class="badge badge-accent hover:underline"><i class="icon icon-box-arrow-up-right" aria-hidden="true"></i> Website</a>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-1 border-t border-line px-3 py-2">
                            <button type="button" class="icon-btn" wire:click="updateOrder({{ $review->id }}, 'up')" @disabled($review->display_order <= 0) title="Move up" aria-label="Move up"><i class="icon icon-arrow-up" aria-hidden="true"></i></button>
                            <button type="button" class="icon-btn" wire:click="updateOrder({{ $review->id }}, 'down')" title="Move down" aria-label="Move down"><i class="icon icon-arrow-down" aria-hidden="true"></i></button>
                            <span class="mx-1 h-5 w-px bg-line" aria-hidden="true"></span>
                            <button type="button" class="icon-btn" wire:click="toggleActive({{ $review->id }})" title="{{ $review->is_active ? 'Hide from website' : 'Show on website' }}" aria-label="{{ $review->is_active ? 'Hide from website' : 'Show on website' }}">
                                <i class="icon {{ $review->is_active ? 'icon-eye' : 'icon-eye-slash' }}" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="icon-btn" wire:click="toggleFeatured({{ $review->id }})" title="{{ $review->is_featured ? 'Unfeature' : 'Feature' }}" aria-label="{{ $review->is_featured ? 'Unfeature' : 'Feature' }}">
                                <i class="icon {{ $review->is_featured ? 'icon-star-fill text-amber-500' : 'icon-star' }}" aria-hidden="true"></i>
                            </button>
                            <span class="ml-auto flex items-center gap-1">
                                <a href="{{ route('admin.reviews.edit', $review) }}" wire:navigate class="icon-btn" title="Edit" aria-label="Edit review"><i class="icon icon-pencil" aria-hidden="true"></i></a>
                                <button type="button" class="icon-btn icon-btn-danger" wire:click="deleteReview({{ $review->id }})" wire:confirm="Delete the review from {{ $review->reviewer_name }}? This cannot be undone." title="Delete" aria-label="Delete review"><i class="icon icon-trash3" aria-hidden="true"></i></button>
                            </span>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="card mt-4">
                {{ $reviews->links('components.admin.pagination') }}
            </div>
        @else
            <div class="card">
                <x-admin.empty icon="icon-star" :title="$search || $status ? 'No reviews match your filters' : 'No reviews yet'" :text="$search || $status ? 'Try a different search or filter.' : 'Add a client testimonial to show it on the website.'">
                    @unless ($search || $status)
                        <a href="{{ route('admin.reviews.create') }}" wire:navigate class="btn btn-primary"><i class="icon icon-plus-lg" aria-hidden="true"></i> New review</a>
                    @endunless
                </x-admin.empty>
            </div>
        @endif
    </div>
</div>
