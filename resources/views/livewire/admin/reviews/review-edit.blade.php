<div>
    <x-admin.page-header title="Edit review" :subtitle="'From ' . ($review->reviewer_name ?: 'reviewer') . ($review->company_name ? ' · ' . $review->company_name : '')">
        <x-slot:actions>
            <a href="{{ route('admin.reviews.index') }}" wire:navigate class="btn btn-ghost"><i class="icon icon-arrow-left" aria-hidden="true"></i> All reviews</a>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.review-form :rating="$rating" :upload="$reviewer_image" :existing="$review->reviewer_image" :gradient-options="$gradientOptions" :name="$reviewer_name" remove-upload="removeNewImage" submit-label="Save changes" />
</div>
