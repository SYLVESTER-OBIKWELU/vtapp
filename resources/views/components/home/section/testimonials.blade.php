@php
    use App\Models\Review;

    try {
        $reviews = Review::active()->ordered()->get();
    } catch (\Exception $e) {
        $reviews = collect();
    }

    $fallbackReviews = [
        [
            'reviewer_name' => 'TWEX',
            'company_name' => 'The Western Exim Services Ltd.',
            'reviewer_image' => asset('home/img/testimonials/thumbs/testimonials-1.jpg'),
            'review_text' => 'We give VTAPP five stars for their exceptional work. They delivered more than we expected, their user friendly UI UX design is absolutely amazing, thank you so much VTAPP.',
            'rating' => 5,
        ],
        [
            'reviewer_name' => 'GOLF LTD',
            'company_name' => 'Crypto exchange group',
            'reviewer_image' => asset('home/img/testimonials/thumbs/testimonials-2.jpg'),
            'review_text' => 'From idea to launch, VTAPP was instrumental in building our exchange website. The UI is beautiful, performance is smooth, and they stayed with us post-launch for optimization and updates. Highly recommend!',
            'rating' => 5,
        ],
        [
            'reviewer_name' => 'OSCARMOH',
            'company_name' => 'Water Industrial Firm',
            'reviewer_image' => asset('home/img/testimonials/thumbs/testimonials-3.jpg'),
            'review_text' => 'We approached VTAPP to modernize our outdated corporate website. The result exceeded expectations. The new site is visually impressive and technically robust — our clients can now monitor plant data in real-time.',
            'rating' => 5,
        ],
        [
            'reviewer_name' => 'Eze Chidera Ezigbo',
            'company_name' => 'Freelancer',
            'reviewer_image' => asset('home/img/testimonials/thumbs/testimonials-4.jpg'),
            'review_text' => 'My WORK was transformed into a fast, stunning website with integrated parts. The process was smooth and the team even gave me a short training after delivery.',
            'rating' => 5,
        ],
    ];

    $items = $reviews->isNotEmpty()
        ? $reviews->map(fn ($r) => [
            'reviewer_name' => $r->reviewer_name,
            'company_name' => collect([$r->reviewer_title, $r->company_name])->filter()->join(', '),
            'reviewer_image' => $r->reviewer_image ? asset('storage/' . $r->reviewer_image) : null,
            'review_text' => $r->review_text,
            'rating' => (int) $r->rating,
        ])
        : collect($fallbackReviews);
@endphp

<section id="testimonials" class="section border-t border-line bg-surface">
    <div class="container-site">
        <div class="flex flex-col justify-between gap-8 md:flex-row md:items-end">
            <div class="max-w-2xl" data-reveal>
                <p class="eyebrow">Client feedback</p>
                <h2 class="h-section">Trusted by the businesses we work with.</h2>
            </div>
            @php $avg = round($items->avg('rating') ?: 5, 1); @endphp
            <div class="card flex items-center gap-4 px-5 py-4" data-reveal style="--reveal-delay:.08s">
                <span class="text-4xl font-semibold tracking-tight text-fg">{{ number_format($avg, 1) }}</span>
                <div>
                    <div class="flex gap-0.5 text-amber-500" aria-hidden="true">
                        @for ($i = 0; $i < 5; $i++)<i class="icon icon-star-fill text-sm"></i>@endfor
                    </div>
                    <p class="mt-1 text-xs text-muted">Average rating from {{ $items->count() }} client reviews</p>
                </div>
            </div>
        </div>

        <div class="mt-12 grid gap-5 md:grid-cols-2">
            @foreach ($items as $index => $review)
                <figure class="card spotlight lift relative flex flex-col p-5 sm:p-8" data-reveal style="--reveal-delay: {{ ($index % 2) * 0.08 }}s">
                    <i class="icon icon-quote absolute right-6 top-4 text-6xl leading-none text-accent/15" aria-hidden="true"></i>
                    @if (!empty($review['rating']))
                        <div class="flex gap-0.5 text-sm text-amber-500" aria-label="{{ $review['rating'] }} out of 5">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="icon {{ $i <= $review['rating'] ? 'icon-star-fill' : 'icon-star text-subtle' }}" aria-hidden="true"></i>
                            @endfor
                        </div>
                    @endif
                    <blockquote class="mt-5 flex-1 text-[17px] leading-relaxed text-fg">
                        “{{ $review['review_text'] }}”
                    </blockquote>
                    <figcaption class="mt-6 flex items-center gap-3 border-t border-line pt-5">
                        @if (!empty($review['reviewer_image']))
                            <img decoding="async" src="{{ $review['reviewer_image'] }}" alt="" loading="lazy"
                                class="size-10 rounded-full border border-line bg-surface object-cover">
                        @else
                            <span class="flex size-10 items-center justify-center rounded-full border border-line bg-bg text-sm font-semibold text-muted">
                                {{ mb_substr($review['reviewer_name'], 0, 1) }}
                            </span>
                        @endif
                        <div>
                            <p class="text-sm font-semibold text-fg">{{ $review['reviewer_name'] }}</p>
                            <p class="text-sm text-muted">{{ $review['company_name'] }}</p>
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
