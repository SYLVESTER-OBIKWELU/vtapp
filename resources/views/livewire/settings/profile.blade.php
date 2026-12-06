<x-admin.settings-layout heading="Profile" subheading="Your name and the email address you sign in with.">
    <form wire:submit="updateProfileInformation" class="max-w-lg space-y-5" novalidate>
        <div>
            <label class="field-label" for="name">Name</label>
            <input id="name" type="text" wire:model="name" class="field" required autofocus autocomplete="name">
            @error('name') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="field-label" for="email">Email</label>
            <input id="email" type="email" wire:model="email" class="field" required autocomplete="email">
            @error('email') <span class="field-error">{{ $message }}</span> @enderror
            <span class="field-hint">Changing your email address requires verifying the new address.</span>

            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <div class="mt-3 flex items-start gap-3 rounded-lg border border-amber-500/25 bg-amber-500/10 p-3.5 text-sm text-amber-800 dark:text-amber-300">
                    <i class="icon icon-exclamation-triangle mt-0.5" aria-hidden="true"></i>
                    <div>
                        <p>Your email address is unverified.</p>
                        <button type="button" class="mt-1 font-medium underline underline-offset-4 hover:no-underline" wire:click.prevent="resendVerificationNotification">
                            Re-send the verification email
                        </button>
                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 font-medium text-emerald-700 dark:text-emerald-400">A new verification link has been sent to your email address.</p>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="updateProfileInformation">
                <i class="icon icon-arrow-repeat animate-spin" wire:loading wire:target="updateProfileInformation" aria-hidden="true"></i>
                Save changes
            </button>
        </div>
    </form>

    <x-slot:after>
        <livewire:settings.delete-user-form />
    </x-slot:after>
</x-admin.settings-layout>
