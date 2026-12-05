{{-- Preloader: brand splash in the site's navy, matching the hero. --}}
<div id="preloader" class="vt-preloader" role="status" aria-live="polite">
    <div class="vt-preloader__glow" aria-hidden="true"></div>

    <div class="vt-preloader__inner">
        <div class="vt-preloader__mark">
            <svg class="vt-preloader__ring" viewBox="0 0 120 120" aria-hidden="true">
                <circle cx="60" cy="60" r="56" class="vt-preloader__track" />
                <circle cx="60" cy="60" r="56" class="vt-preloader__arc" />
            </svg>
            <img src="{{ asset('home/img/logo.png') }}" alt="" class="vt-preloader__logo">
        </div>

        <p class="vt-preloader__word">VTAPP</p>
        <div class="vt-preloader__bar" aria-hidden="true"><span></span></div>
        <span class="sr-only">Loading</span>
    </div>
</div>

<style>
    .vt-preloader {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: grid;
        place-items: center;
        background: #070b24;
        transition: opacity .6s cubic-bezier(.22, 1, .36, 1), visibility .6s;
    }

    .vt-preloader.is-hidden {
        opacity: 0;
        visibility: hidden;
    }

    .vt-preloader.is-hidden .vt-preloader__inner {
        transform: translateY(-8px) scale(.98);
    }

    .vt-preloader__glow {
        position: absolute;
        inset: 0;
        background:
            radial-gradient(36rem 24rem at 50% 45%, rgb(47 91 255 / .22), transparent 70%);
        pointer-events: none;
    }

    .vt-preloader__inner {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: transform .6s cubic-bezier(.22, 1, .36, 1);
        animation: vt-pre-in .7s cubic-bezier(.22, 1, .36, 1) both;
    }

    .vt-preloader__mark {
        position: relative;
        width: 104px;
        height: 104px;
        display: grid;
        place-items: center;
        border-radius: 999px;
        background: rgb(255 255 255 / .04);
        box-shadow: inset 0 0 0 1px rgb(255 255 255 / .08), 0 20px 60px -20px rgb(47 91 255 / .6);
    }

    .vt-preloader__ring {
        position: absolute;
        inset: -8px;
        width: calc(100% + 16px);
        height: calc(100% + 16px);
        animation: vt-pre-spin 1.4s linear infinite;
    }

    .vt-preloader__track,
    .vt-preloader__arc {
        fill: none;
        stroke-width: 2;
    }

    .vt-preloader__track {
        stroke: rgb(255 255 255 / .08);
    }

    .vt-preloader__arc {
        stroke: #6d8bff;
        stroke-linecap: round;
        stroke-dasharray: 90 262;
    }

    .vt-preloader__logo {
        width: 52px;
        height: auto;
        animation: vt-pre-breathe 2.4s ease-in-out infinite;
    }

    .vt-preloader__word {
        margin-top: 28px;
        font-family: "Geist", ui-sans-serif, system-ui, sans-serif;
        font-size: 13px;
        font-weight: 600;
        letter-spacing: .42em;
        padding-left: .42em;
        color: rgb(255 255 255 / .85);
    }

    .vt-preloader__bar {
        position: relative;
        width: 140px;
        height: 2px;
        margin-top: 16px;
        overflow: hidden;
        border-radius: 999px;
        background: rgb(255 255 255 / .1);
    }

    .vt-preloader__bar span {
        position: absolute;
        inset: 0 auto 0 0;
        width: 40%;
        border-radius: inherit;
        background: #6d8bff;
        animation: vt-pre-bar 1.2s cubic-bezier(.65, 0, .35, 1) infinite;
    }

    @keyframes vt-pre-in {
        from { opacity: 0; transform: translateY(8px); }
    }

    @keyframes vt-pre-spin {
        to { transform: rotate(360deg); }
    }

    @keyframes vt-pre-breathe {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: .85; transform: scale(.96); }
    }

    @keyframes vt-pre-bar {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(260%); }
    }

    @media (prefers-reduced-motion: reduce) {
        .vt-preloader__ring,
        .vt-preloader__logo,
        .vt-preloader__bar span {
            animation: none;
        }
    }
</style>

<script>
    (function () {
        var el = document.getElementById('preloader');
        if (!el) return;
        var done = false;

        function hide() {
            if (done) return;
            done = true;
            el.classList.add('is-hidden');
            setTimeout(function () { el.remove(); }, 700);
        }

        if (document.readyState === 'complete') {
            setTimeout(hide, 200);
        } else {
            window.addEventListener('load', function () { setTimeout(hide, 300); });
        }
        // Never block the page for long on slow third-party assets.
        setTimeout(hide, 3500);
    })();
</script>
