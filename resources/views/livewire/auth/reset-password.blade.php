<div>
    <x-admin.auth-header icon="icon-shield-lock" title="Choose a new password" description="Use at least 8 characters. A mix of words, numbers and symbols is strongest." />

    <x-admin.auth-status :status="session('status')" />

    <form wire:submit="resetPassword" class="space-y-5" novalidate>
        <div>
            <label class="field-label" for="email">Email address</label>
            <input id="email" type="email" wire:model="email" required autocomplete="email"
                @class(['field', 'border-red-500 focus:border-red-500 focus:ring-red-500/20' => $errors->has('email')])
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email') <span id="email-error" class="field-error">{{ $message }}</span> @enderror
        </div>

        <x-admin.auth-password id="password" label="New password" wire:model="password" autocomplete="new-password" placeholder="New password" />
        <x-admin.auth-password id="password_confirmation" label="Confirm new password" wire:model="password_confirmation" autocomplete="new-password" placeholder="Repeat the new password" />

        <x-admin.auth-submit target="resetPassword" icon="icon-check2">Reset password</x-admin.auth-submit>
    </form>

    <p class="mt-8 text-center text-sm text-muted">
        <a href="{{ route('login') }}" wire:navigate class="font-medium text-accent hover:underline">Back to sign in</a>
    </p>
</div>
