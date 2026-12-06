<?php

namespace App\Livewire\Admin\Reviews;

use App\Livewire\Admin\Reviews\Concerns\ManagesReviewImages;
use App\Models\Review;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Reviews')]
class ReviewIndex extends Component
{
    use ManagesReviewImages, WithPagination;

    #[Url(history: true, except: '')]
    public string $search = '';

    #[Url(history: true, except: '')]
    public string $status = '';

    #[Url(history: true, except: 12)]
    public int $perPage = 12;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function deleteReview(int $reviewId): void
    {
        $review = Review::find($reviewId);
        if (! $review) {
            return;
        }

        $this->deleteStoredImage($review->reviewer_image);
        $review->delete();

        $this->dispatch('alert', text: 'Review deleted.', icon: 'success');
    }

    public function toggleActive(int $reviewId): void
    {
        $review = Review::find($reviewId, ['id', 'is_active']);
        if ($review) {
            $review->update(['is_active' => ! $review->is_active]);
            $this->dispatch('alert', text: $review->is_active ? 'Review published.' : 'Review hidden from the website.', icon: 'success');
        }
    }

    public function toggleFeatured(int $reviewId): void
    {
        $review = Review::find($reviewId, ['id', 'is_featured']);
        if ($review) {
            $review->update(['is_featured' => ! $review->is_featured]);
            $this->dispatch('alert', text: $review->is_featured ? 'Review featured.' : 'Review no longer featured.', icon: 'success');
        }
    }

    public function updateOrder(int $reviewId, string $direction): void
    {
        $review = Review::find($reviewId, ['id', 'display_order']);
        if (! $review) {
            return;
        }

        if ($direction === 'up' && $review->display_order > 0) {
            $review->decrement('display_order');
        } elseif ($direction === 'down') {
            $review->increment('display_order');
        }
    }

    public function render()
    {
        $reviews = Review::query()
            ->select(['id', 'reviewer_name', 'reviewer_title', 'company_name', 'company_website', 'reviewer_image', 'review_text', 'rating', 'is_featured', 'is_active', 'display_order', 'created_at'])
            ->search($this->search)
            ->when($this->status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($this->status === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($this->status === 'featured', fn ($q) => $q->where('is_featured', true))
            ->ordered()
            ->paginate($this->perPage);

        $counts = Review::query()->selectRaw(
            'COUNT(*) as total, SUM(is_active = 1) as active, SUM(is_active = 0) as inactive, SUM(is_featured = 1) as featured'
        )->first();

        return view('livewire.admin.reviews.review-index', compact('reviews', 'counts'));
    }
}
