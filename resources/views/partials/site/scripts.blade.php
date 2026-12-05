<script src="https://www.google.com/recaptcha/enterprise.js" async defer></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function vtToast(icon, title) {
        Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            },
        }).fire({ icon: icon, title: title });
    }

    window.addEventListener('alert', (event) => vtToast(event.detail.icon, event.detail.text));
</script>

@if (session('message'))
    <script>
        window.addEventListener('load', function () {
            @foreach (session('message') as $msg)
                vtToast(@json($msg[2]), @json($msg[1]));
            @endforeach
        });
    </script>
@endif

<!--Start of Tawk.to Script-->
<script type="text/javascript">
    // Load the chat widget after the page has settled (or on first interaction),
    // so it doesn't compete with first paint and the first scroll.
    var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
    Tawk_API.customStyle = { zIndex: 40 };
    (function () {
        var loaded = false;
        function loadTawk() {
            if (loaded) return;
            loaded = true;
            var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/683203cffa3c1f19045d9f8c/1is1ltpds';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        }
        ['pointerdown', 'keydown'].forEach(function (e) { window.addEventListener(e, loadTawk, { once: true, passive: true }); });
        window.addEventListener('load', function () {
            ('requestIdleCallback' in window) ? requestIdleCallback(function () { setTimeout(loadTawk, 2500); }) : setTimeout(loadTawk, 4000);
        });
    })();
</script>
<!--End of Tawk.to Script-->
