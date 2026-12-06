{{-- Kept for compatibility: all admin auth pages share the split layout. --}}
<x-layouts.auth.split :title="$title ?? null">
    {{ $slot }}
</x-layouts.auth.split>
