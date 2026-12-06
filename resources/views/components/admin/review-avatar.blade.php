{{--
    Reviewer photo or initial. $path may be an upload on the public disk ("reviews/x.jpg"),
    a bundled file ("/home/img/...") or a full URL.
--}}
@props(['path' => null, 'name' => '', 'size' => 'size-11 text-base'])

@php
    $src = null;
    if ($path) {
        $src = preg_match('#^https?://#i', $path) ? $path : (str_starts_with($path, '/') ? asset(ltrim($path, '/')) : asset('storage/' . $path));
    }
    $initial = strtoupper(mb_substr(trim((string) $name) ?: '?', 0, 1));
@endphp

@if ($src)
    <img src="{{ $src }}" alt="" loading="lazy" decoding="async" {{ $attributes->merge(['class' => "$size shrink-0 rounded-full border border-line object-cover"]) }}>
@else
    <span {{ $attributes->merge(['class' => "$size flex shrink-0 items-center justify-center rounded-full bg-accent-soft font-semibold text-accent"]) }} aria-hidden="true">{{ $initial }}</span>
@endif
