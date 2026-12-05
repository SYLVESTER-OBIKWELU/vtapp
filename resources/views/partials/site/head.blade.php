<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="color-scheme" content="light dark" />

{{-- Apply the saved theme before first paint to avoid a flash. Follows the system setting by default. --}}
<script>
    (function () {
        document.documentElement.classList.add('js');
        try {
            var t = localStorage.getItem('vtapp-theme') || 'system';
            var dark = t === 'dark' || (t === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            if (dark) document.documentElement.classList.add('dark');
        } catch (e) {}
    })();
</script>

<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('home/img/apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('home/img/favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('home/img/favicon-16x16.png') }}">
<link rel="manifest" href="{{ asset('home/img/site.webmanifest') }}">

<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&family=Geist+Mono:wght@400;500&display=swap" rel="stylesheet" />

<link href="{{ asset('home/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet" />

@vite(['resources/css/site.css', 'resources/js/site.js'])
