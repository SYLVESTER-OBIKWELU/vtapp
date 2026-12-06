<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="color-scheme" content="light dark" />
<meta name="robots" content="noindex, nofollow" />
<meta name="csrf-token" content="{{ csrf_token() }}" />

<title>{{ $title ? $title . ' · ' : '' }}VTAPP Admin</title>

{{-- Apply the saved theme before first paint (shared with the public site). --}}
<script>
    (function () {
        try {
            if (localStorage.getItem('vtapp-sidebar-collapsed') === '1') document.documentElement.setAttribute('data-sidebar-collapsed', '');
            var t = localStorage.getItem('vtapp-theme') || 'system';
            var dark = t === 'dark' || (t === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', dark);
        } catch (e) {}
    })();
</script>

<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('home/img/favicon-32x32.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('home/img/apple-touch-icon.png') }}">

<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet" />

@vite(['resources/css/admin.css', 'resources/js/admin.js'])
@livewireStyles
