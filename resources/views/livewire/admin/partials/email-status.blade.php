@php
    $map = [
        'queued' => ['badge-neutral', 'Queued'],
        'sending' => ['badge-amber', 'Sending'],
        'sent' => ['badge-green', 'Sent'],
        'partial' => ['badge-amber', 'Partly sent'],
        'failed' => ['badge-red', 'Failed'],
    ];
    [$class, $label] = $map[$status] ?? ['badge-neutral', ucfirst((string) $status)];
@endphp
<span class="badge badge-dot {{ $class }}">{{ $label }}</span>
