<?php

namespace App\Livewire\Admin\Reviews;

use App\Livewire\Admin\Reviews\Concerns\ManagesReviewImages;
use App\Models\Review;
use Livewire\Component;
use Livewire\WithFileUploads;

class ReviewEdit extends Component
{
    use ManagesReviewImages, WithFileUploads;

    public Review $review;

    public string $reviewer_name = '';

    public string $reviewer_title = '';

    public string $company_name = '';

    public string $company_tagline = '';

    public string $company_website = '';

    public $reviewer_image;

    public string $review_text = '';

    public int $rating = 5;

    public string $gradient_color = 'from-cyan-400 to-blue-500';

    public bool $is_featured = false;

    public bool $is_active = true;

    public $display_order = 0;

    protected function rules(): array
    {
        return [
            'reviewer_name' => 'required|min:2|max:255',
            'reviewer_title' => 'nullable|max:255',
            'company_name' => 'nullable|max:255',
            'company_tagline' => 'nullable|max:255',
            'company_website' => 'nullable|url|max:255',
            'reviewer_image' => 'nullable|image|max:2048',
            'review_text' => 'required|min:10',
            'rating' => 'required|integer|min:1|max:5',
            'gradient_color' => 'required',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'display_order' => 'integer|min:0',
        ];
    }

    public function mount(Review $review): void
    {
        $this->review = $review;
        $this->reviewer_name = (string) $review->reviewer_name;
        $this->reviewer_title = (string) $review->reviewer_title;
        $this->company_name = (string) $review->company_name;
        $this->company_tagline = (string) $review->company_tagline;
        $this->company_website = (string) $review->company_website;
        $this->review_text = (string) $review->review_text;
        $this->rating = (int) ($review->rating ?: 5);
        $this->gradient_color = (string) ($review->gradient_color ?: 'from-cyan-400 to-blue-500');
        $this->is_featured = (bool) $review->is_featured;
        $this->is_active = (bool) $review->is_active;
        $this->display_order = (int) $review->display_order;
    }

    public function setRating(int $rating): void
    {
        $this->rating = max(1, min(5, $rating));
    }

    public function removeExistingImage(): void
    {
        $this->deleteStoredImage($this->review->reviewer_image);
        $this->review->update(['reviewer_image' => null]);
        $this->dispatch('alert', text: 'Photo removed.', icon: 'success');
    }

    public function removeNewImage(): void
    {
        $this->reviewer_image = null;
    }

    public function save()
    {
        $this->validate();

        $imagePath = $this->review->reviewer_image;
        if ($this->reviewer_image) {
            $this->deleteStoredImage($imagePath);
            $imagePath = $this->reviewer_image->store('reviews', 'public');
        }

        $this->review->update([
            'reviewer_name' => $this->reviewer_name,
            'reviewer_title' => $this->reviewer_title ?: null,
            'company_name' => $this->company_name ?: null,
            'company_tagline' => $this->company_tagline ?: null,
            'company_website' => $this->company_website ?: null,
            'reviewer_image' => $imagePath,
            'review_text' => $this->review_text,
            'rating' => $this->rating,
            'gradient_color' => $this->gradient_color,
            'is_featured' => $this->is_featured,
            'is_active' => $this->is_active,
            'display_order' => $this->display_order,
        ]);

        session()->flash('success', 'Review updated.');
        $this->redirectRoute('admin.reviews.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.reviews.review-edit', [
            'gradientOptions' => Review::getGradientOptions(),
        ]);
    }
}
