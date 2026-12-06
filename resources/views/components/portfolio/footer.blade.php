<footer class="relative overflow-hidden bg-ink text-white">
    <div class="container-site">
        <div class="flex flex-col items-start justify-between gap-8 border-b border-white/10 py-14 md:flex-row md:items-center">
            <div class="flex items-center gap-4">
                <img decoding="async" src="{{ asset('portfolio/img/Portfolio_zoom.jpg') }}" alt="" class="size-12 rounded-full object-cover ring-2 ring-white/15">
                <div>
                    <p class="text-lg font-semibold">Sylvester Obikwelu</p>
                    <p class="text-sm text-white/60">Full-stack engineer &amp; system architect · Founder, <a href="{{ route('home') }}" class="underline-offset-4 hover:text-white hover:underline">VTAPP</a></p>
                </div>
            </div>
            <ul class="flex items-center gap-2">
                @foreach ([
                    ['bi-linkedin', 'LinkedIn', 'https://www.linkedin.com/in/sylvester-obikwelu-997aa9241/'],
                    ['bi-github', 'GitHub', 'https://github.com/SYLVESTER-OBIKWELU'],
                    ['bi-gitlab', 'GitLab', 'https://gitlab.com/SYLVESTER-OBIKWELU'],
                    ['bi-twitter-x', 'X', 'https://x.com/Donvestar'],
                    ['bi-instagram', 'Instagram', 'https://www.instagram.com/iam_donvest/'],
                    ['bi-facebook', 'Facebook', 'https://web.facebook.com/DONVESTER1'],
                ] as [$icon, $label, $url])
                    <li>
                        <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $label }}"
                            class="flex size-10 items-center justify-center rounded-lg border border-white/15 bg-white/5 text-white/70 transition-colors hover:border-white/40 hover:text-white">
                            <i class="bi {{ $icon }}" aria-hidden="true"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="flex flex-col gap-4 py-6 text-sm sm:flex-row sm:items-center sm:justify-between">
            <p class="text-white/50">&copy; {{ date('Y') }} Sylvester Obikwelu. All rights reserved.</p>
            <div class="flex items-center gap-5">
                <a href="mailto:theopensly@gmail.com" class="text-white/60 hover:text-white">theopensly@gmail.com</a>
                <x-site.theme-switch class="!border-white/10 !bg-white/5 [&_button]:!text-white/50 [&_button[aria-pressed=true]]:!bg-white/15 [&_button[aria-pressed=true]]:!text-white" />
            </div>
        </div>
    </div>
</footer>
