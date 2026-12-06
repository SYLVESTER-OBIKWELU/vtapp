{{-- Read-only star rating. --}}
@props(['rating' => 5])

@php $rating = max(0, min(5, (int) $rating)); @endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-0.5 text-sm']) }} role="img" aria-label="{{ $rating }} out of 5 stars">
    @for ($i = 1; $i <= 5; $i++)
        <i class="icon {{ $i <= $rating ? 'icon-star-fill text-amber-500' : 'icon-star text-line-strong' }}" aria-hidden="true"></i>
    @endfor
</span>
