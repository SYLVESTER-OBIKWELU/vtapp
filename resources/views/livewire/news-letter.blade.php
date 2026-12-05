<footer class="relative overflow-hidden bg-ink text-white">
    <div class="container-site relative">
        <div class="grid gap-8 border-b border-white/10 py-14 lg:grid-cols-2 lg:items-center">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight">Insights for growing digital businesses.</h2>
                <p class="mt-2 text-sm text-white/60">Occasional updates on our services, case studies and industry practice. No spam; unsubscribe at any time.</p>
            </div>
            <form wire:submit.prevent="subcribe" class="w-full lg:justify-self-end lg:max-w-md">
                <div class="flex flex-col gap-2 sm:flex-row">
                    <label for="newsletter-email" class="sr-only">Email address</label>
                    <input id="newsletter-email" type="email" wire:model="newsletter" class="field !border-white/15 !bg-white/5 !text-white placeholder:!text-white/40" placeholder="you@company.com" autocomplete="email" />
                    <button type="submit" class="btn shrink-0 bg-white px-5 text-[#0c0f17] hover:bg-white/90" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="subcribe">Subscribe</span>
                        <span wire:loading wire:target="subcribe">Subscribing…</span>
                    </button>
                </div>
                @error('newsletter') <span class="field-error">{{ $message }}</span> @enderror
            </form>
        </div>

        <div class="grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5" aria-label="VTAPP home">
                    <img decoding="async" src="{{ asset('home/img/logo.png') }}" alt="" class="h-7 w-auto" />
                    <span class="text-[15px] font-semibold tracking-tight">VTAPP</span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-white/60">
                    Virtual Tech Applications. Web development, mobile applications, search engine optimisation and
                    technical support for growing businesses.
                </p>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-semibold text-white">Company</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="#about" class="text-white/60 hover:text-white">About</a></li>
                    <li><a href="#process" class="text-white/60 hover:text-white">Process</a></li>
                    @if ($hasHomepageWork ?? false)
                        <li><a href="#work" class="text-white/60 hover:text-white">Work</a></li>
                    @endif
                    <li><a href="#faq" class="text-white/60 hover:text-white">FAQ</a></li>
                    <li><a href="{{ route('portfolio') }}" class="text-white/60 hover:text-white">Founder</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-semibold text-white">Services</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="#services" class="text-white/60 hover:text-white">Web development</a></li>
                    <li><a href="#services" class="text-white/60 hover:text-white">Mobile apps</a></li>
                    <li><a href="#services" class="text-white/60 hover:text-white">UI/UX design</a></li>
                    <li><a href="#services" class="text-white/60 hover:text-white">SEO</a></li>
                    <li><a href="#services" class="text-white/60 hover:text-white">Maintenance</a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="text-sm font-semibold text-white">Contact</h3>
                <ul class="mt-4 space-y-3 text-sm text-white/60">
                    <li><a href="mailto:hello@vtapp.com.ng" class="hover:text-white">hello@vtapp.com.ng</a></li>
                    <li><a href="tel:+2347018508896" class="hover:text-white">+234 701 850 8896</a></li>
                    <li>Awka / Abuja, Nigeria</li>
                </ul>
            </div>
        </div>

        <div class="flex flex-col gap-4 border-t border-white/10 py-6 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-sm text-white/50">&copy; {{ date('Y') }} Virtual Tech Applications (VTAPP). All rights reserved.</p>
            <div wire:ignore><x-site.theme-switch class="!border-white/10 !bg-white/5 [&_button]:!text-white/50 [&_button[aria-pressed=true]]:!bg-white/15 [&_button[aria-pressed=true]]:!text-white" /></div>
        </div>
    </div>
</footer>
