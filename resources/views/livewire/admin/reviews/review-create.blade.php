<div>
    <x-admin.page-header title="New review" subtitle="Add a client testimonial to the website.">
        <x-slot:actions>
            <a href="{{ route('admin.reviews.index') }}" wire:navigate class="btn btn-ghost"><i class="icon icon-arrow-left" aria-hidden="true"></i> All reviews</a>
        </x-slot:actions>
    </x-admin.page-header>

    <x-admin.review-form :rating="$rating" :upload="$reviewer_image" :gradient-options="$gradientOptions" :name="$reviewer_name" remove-upload="removeImage" submit-label="Create review" />
</div>
