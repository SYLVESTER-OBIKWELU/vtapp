<div>
    <x-admin.auth-header icon="icon-key" title="Reset your password" description="Enter your administrator email address and we will send you a secure link to choose a new password." />

    <x-admin.auth-status :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="space-y-5" novalidate>
        <div>
            <label class="field-label" for="email">Email address</label>
            <input id="email" type="email" wire:model="email" required autofocus autocomplete="email" placeholder="name@vtapp.com.ng"
                @class(['field', 'border-red-500 focus:border-red-500 focus:ring-red-500/20' => $errors->has('email')])
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email') <span id="email-error" class="field-error">{{ $message }}</span> @enderror
        </div>

        <x-admin.auth-submit target="sendPasswordResetLink" icon="icon-envelope">Email reset link</x-admin.auth-submit>
    </form>

    <p class="mt-8 text-center text-sm text-muted">
        Remembered it? <a href="{{ route('login') }}" wire:navigate class="font-medium text-accent hover:underline">Back to sign in</a>
    </p>
</div>
