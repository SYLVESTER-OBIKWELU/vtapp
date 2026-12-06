<div>
    <x-admin.auth-header icon="icon-envelope-check" title="Verify your email address" description="We sent a verification link to your email address. Open it to activate access to the admin panel." />

    @if (session('status') == 'verification-link-sent')
        <x-admin.auth-status status="A new verification link has been sent to your email address." />
    @endif

    <div class="space-y-3">
        <button type="button" wire:click="sendVerification" class="btn btn-primary w-full py-3" wire:loading.attr="disabled" wire:target="sendVerification">
            <span wire:loading.remove wire:target="sendVerification" class="inline-flex items-center gap-2"><i class="icon icon-send" aria-hidden="true"></i> Resend verification email</span>
            <span wire:loading.inline-flex wire:target="sendVerification" class="items-center gap-2"><i class="icon icon-arrow-repeat animate-spin" aria-hidden="true"></i> Sending…</span>
        </button>
        <button type="button" wire:click="logout" class="btn btn-ghost w-full">
            <i class="icon icon-box-arrow-right" aria-hidden="true"></i> Sign out
        </button>
    </div>
</div>
