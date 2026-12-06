<div class="mx-auto w-full max-w-md">
    <div class="card p-6 sm:p-8" style="box-shadow: var(--shadow-xl)">
        @if ($done)
            <div class="text-center">
                <span class="mx-auto flex size-12 items-center justify-center rounded-xl border border-line bg-surface text-xl text-accent">
                    <i class="icon icon-check2-circle" aria-hidden="true"></i>
                </span>
                <h1 class="mt-5 text-2xl font-semibold tracking-tight text-fg">You have been unsubscribed</h1>
                <p class="mt-2 text-sm leading-relaxed text-muted">{{ $email }} will no longer receive the VTAPP newsletter. You can subscribe again at any time from our website.</p>
                <a href="{{ url('/') }}" class="btn btn-secondary mt-6"><i class="icon icon-arrow-left" aria-hidden="true"></i> Back to vtapp.com.ng</a>
            </div>
        @else
            <span class="flex size-12 items-center justify-center rounded-xl border border-line bg-surface text-xl text-accent">
                <i class="icon icon-envelope-dash" aria-hidden="true"></i>
            </span>
            <h1 class="mt-5 text-2xl font-semibold tracking-tight text-fg">Unsubscribe from the newsletter</h1>
            <p class="mt-2 text-sm leading-relaxed text-muted">Enter the address you subscribed with and we will stop sending you newsletter emails. Replies to your enquiries are not affected.</p>

            <form wire:submit="unsubscribe" class="mt-6 space-y-4" novalidate>
                <div>
                    <label for="email" class="field-label">Email address</label>
                    <input id="email" type="email" wire:model="email" class="field" placeholder="you@example.com" autocomplete="email" required>
                    @error('email') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="btn btn-primary w-full py-3" wire:loading.attr="disabled" wire:target="unsubscribe">
                    <span wire:loading.remove wire:target="unsubscribe">Unsubscribe</span>
                    <span wire:loading wire:target="unsubscribe" class="inline-flex items-center gap-2"><i class="icon icon-arrow-repeat animate-spin" aria-hidden="true"></i> Please wait…</span>
                </button>
            </form>
            <p class="mt-5 text-center text-xs text-subtle">Did not mean to come here? You can safely close this page.</p>
        @endif
    </div>
</div>
