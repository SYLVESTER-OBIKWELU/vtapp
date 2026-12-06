{{--
    Category label plus icons for the platforms a project runs on (or serves).
    Platforms come from the project's tags ("Web", "iOS & Android",
    "Windows / macOS / Linux", "All platforms"), falling back to its category.
--}}
@props(['category' => null, 'tags' => []])
@php
    $all = [
        'web' => ['icon-globe2', 'Web'],
        'android' => ['icon-android2', 'Android'],
        'apple' => ['icon-apple', 'iOS & macOS'],
        'windows' => ['icon-windows', 'Windows'],
        'linux' => ['icon-ubuntu', 'Linux'],
    ];
    $everything = ['web', 'android', 'apple', 'windows', 'linux'];

    $text = strtolower(implode(' | ', (array) $tags));
    $found = [];
    if (str_contains($text, 'all platforms')) {
        $found = $everything;
    } else {
        if (preg_match('/(^|\| )web( \||$)/', $text)) $found[] = 'web';
        if (str_contains($text, 'android')) $found[] = 'android';
        if (str_contains($text, 'ios') || str_contains($text, 'macos')) $found[] = 'apple';
        if (str_contains($text, 'windows')) $found[] = 'windows';
        if (str_contains($text, 'linux')) $found[] = 'linux';
    }

    $platforms = $found ?: match (strtolower((string) $category)) {
        'cross-platform' => $everything,
        'mobile' => ['android', 'apple'],
        'web' => ['web'],
        default => [],
    };
    $platforms = array_values(array_intersect(array_keys($all), $platforms));
    if (in_array('apple', $platforms) && ! array_intersect(['windows', 'linux'], $platforms)) {
        $all['apple'][1] = 'iOS';
    }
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
                        <i class="icon {{ $icon }}" aria-hidden="true"></i>
                        <span class="sr-only">{{ $label }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endif
