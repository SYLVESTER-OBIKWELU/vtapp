{{--
    Category label plus icons for the platforms a project runs on.
    Platforms are derived from the project category.
--}}
@props(['category' => null])
@php
    $all = [
        'web' => ['bi-globe2', 'Web'],
        'android' => ['bi-android2', 'Android'],
        'apple' => ['bi-apple', 'iOS & macOS'],
        'ios' => ['bi-apple', 'iOS'],
        'windows' => ['bi-windows', 'Windows'],
        'linux' => ['bi-ubuntu', 'Linux'],
    ];
    $platforms = match (strtolower((string) $category)) {
        'cross-platform' => ['web', 'android', 'apple', 'windows', 'linux'],
        'mobile' => ['android', 'ios'],
        'web' => ['web'],
        default => [],
    };
@endphp

@if ($category)
    <div {{ $attributes->merge(['class' => 'flex items-center justify-between gap-3']) }}>
        <p class="whitespace-nowrap text-xs font-medium uppercase tracking-[0.12em] text-accent">{{ $category }}</p>
        @if ($platforms)
            <ul class="flex shrink-0 items-center gap-1" aria-label="Supported platforms">
                @foreach ($platforms as $key)
                    @php [$icon, $label] = $all[$key]; @endphp
                    <li title="{{ $label }}"
                        class="flex size-6 items-center justify-center rounded-md border border-line bg-surface text-xs text-muted transition-colors group-hover:text-fg">
                        <i class="bi {{ $icon }}" aria-hidden="true"></i>
                        <span class="sr-only">{{ $label }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endif
