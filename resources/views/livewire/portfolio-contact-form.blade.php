<div>
    <section id="contact" class="section relative">

        <div class="container-site">
            <div class="mx-auto max-w-2xl text-center" data-reveal>
                <p class="eyebrow">Contact</p>
                <h2 class="h-section">Let’s discuss your project.</h2>
                <p class="lead">
                    Share your objectives, timeline and budget. I reply to every enquiry within one business day.
                </p>
            </div>

            <div class="card mt-14 grid overflow-hidden lg:grid-cols-5" style="box-shadow: var(--shadow-xl)" data-reveal>
                {{-- Information panel --}}
                <div class="relative overflow-hidden bg-ink p-6 text-white sm:p-10 lg:col-span-2" wire:ignore>
                    <div class="pointer-events-none absolute -bottom-24 -right-24 size-72 rounded-full"
                        style="background: radial-gradient(closest-side, rgb(47 91 255 / .45), transparent)" aria-hidden="true"></div>

                    <div class="relative">
                        <h3 class="text-xl font-semibold">Contact details</h3>
                        <p class="mt-2 text-sm leading-relaxed text-white/60">Prefer to speak directly? Reach me using any of the channels below.</p>

                        <ul class="mt-8 space-y-5">
                            @foreach ([
                                ['icon-envelope', 'Email', 'theopensly@gmail.com', 'mailto:theopensly@gmail.com'],
                                ['icon-telephone', 'Phone', '+234 701 850 8896', 'tel:+2347018508896'],
                                ['icon-geo-alt', 'Location', 'Awka / Abuja, Nigeria', null],
                                ['icon-linkedin', 'LinkedIn', 'Sylvester Obikwelu', 'https://www.linkedin.com/in/sylvester-obikwelu-997aa9241/'],
                            ] as [$icon, $label, $value, $href])
                                <li class="flex items-start gap-4">
                                    <span class="flex size-10 shrink-0 items-center justify-center rounded-lg border border-white/15 bg-white/5 text-[#8fa2ff]">
                                        <i class="icon {{ $icon }}" aria-hidden="true"></i>
                                    </span>
                                    <div>
                                        <p class="text-xs text-white/50">{{ $label }}</p>
                                        @if ($href)
                                            <a href="{{ $href }}" class="text-sm font-medium hover:text-[#8fa2ff]">{{ $value }}</a>
                                        @else
                                            <p class="text-sm font-medium">{{ $value }}</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-10 border-t border-white/10 pt-8">
                            <p class="text-xs font-medium uppercase tracking-[0.14em] text-white/50">What happens next</p>
                            <ol class="mt-4 space-y-3 text-sm text-white/80">
                                <li class="flex gap-3"><span class="font-mono text-[#8fa2ff]">01</span> I review your enquiry within one business day.</li>
                                <li class="flex gap-3"><span class="font-mono text-[#8fa2ff]">02</span> A short discovery call to clarify requirements.</li>
                                <li class="flex gap-3"><span class="font-mono text-[#8fa2ff]">03</span> You receive a recommended approach, estimate and timeline.</li>
                            </ol>
                        </div>
                    </div>
                </div>

                {{-- Form --}}
                <form wire:submit.prevent="sendMessage" class="space-y-5 p-5 sm:p-10 lg:col-span-3" novalidate>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="pc-name" class="field-label">Full name</label>
                            <input id="pc-name" type="text" wire:model="name" class="field" autocomplete="name" placeholder="Jane Okafor" />
                            @error('name') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label for="pc-email" class="field-label">Work email</label>
                            <input id="pc-email" type="email" wire:model="email" class="field" autocomplete="email" placeholder="jane@company.com" />
                            @error('email') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="pc-subject" class="field-label">Subject</label>
                        <input id="pc-subject" type="text" wire:model="subject" class="field" placeholder="e.g. New company website" />
                        @error('subject') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="pc-body" class="field-label">Project details</label>
                        <textarea id="pc-body" wire:model="body" rows="7" class="field resize-y"
                            placeholder="Objectives, key features, timeline and approximate budget"></textarea>
                        @error('body') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex flex-col gap-4 pt-2 sm:flex-row sm:items-center sm:justify-between">
                        <p class="flex items-center gap-2 text-xs text-subtle"><i class="icon icon-shield-lock" aria-hidden="true"></i> Your details are used only to respond to this enquiry.</p>
                        <button type="submit" class="btn btn-primary px-6 py-3" wire:loading.attr="disabled" wire:target="sendMessage">
                            <span wire:loading.remove wire:target="sendMessage" class="inline-flex items-center gap-2">Send enquiry <i class="icon icon-send" aria-hidden="true"></i></span>
                            <span wire:loading wire:target="sendMessage" class="inline-flex items-center gap-2"><i class="icon icon-arrow-repeat animate-spin" aria-hidden="true"></i> Sending…</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
