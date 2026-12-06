{{-- Admin pages and full-page admin Livewire components render inside the admin layout. --}}
<x-layouts.admin :title="$title ?? null">
    {{ $slot }}
</x-layouts.admin>
