{{-- Success / info alert for auth pages (e.g. "reset link sent"). --}}
@props(['status' => null, 'tone' => 'success'])

@if ($status)
    <div role="status" {{ $attributes->merge(['class' => 'mb-6 flex items-start gap-3 rounded-lg border px-4 py-3 text-sm ' . ($tone === 'success'
        ? 'border-emerald-500/25 bg-emerald-500/10 text-emerald-800 dark:text-emerald-300'
        : 'border-accent/25 bg-accent-soft text-fg')]) }}>
        <i class="icon {{ $tone === 'success' ? 'icon-check-circle-fill text-emerald-500' : 'icon-info-circle-fill text-accent' }} mt-0.5" aria-hidden="true"></i>
        <p class="leading-relaxed">{{ $status }}</p>
    </div>
@endif
