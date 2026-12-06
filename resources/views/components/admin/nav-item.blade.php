@props(['href', 'icon', 'active' => false, 'count' => null])

<a href="{{ $href }}" wire:navigate.hover title="{{ trim(strip_tags($slot)) }}" {{ $attributes->merge(['class' => 'adm-nav-item']) }} @if ($active) aria-current="page" @endif>
    <i class="icon {{ $icon }}" aria-hidden="true"></i>
    <span class="adm-nav-text truncate">{{ $slot }}</span>
    @if ($count)
        <span class="adm-count" aria-label="{{ $count }} new">{{ $count > 99 ? '99+' : $count }}</span>
    @endif
</a>
