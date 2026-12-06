<div>
    <x-admin.auth-header title="Sign in to VTAPP Admin" description="Use your administrator account to manage enquiries, projects and communications." />

    <x-admin.auth-status :status="session('status')" />

    <form wire:submit="login" class="space-y-5" novalidate>
        <div>
            <label class="field-label" for="email">Email address</label>
            <input id="email" type="email" wire:model="email" required autofocus autocomplete="email" placeholder="name@vtapp.com.ng"
                @class(['field', 'border-red-500 focus:border-red-500 focus:ring-red-500/20' => $errors->has('email')])
                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email') <span id="email-error" class="field-error">{{ $message }}</span> @enderror
        </div>

        <x-admin.auth-password id="password" wire:model="password" autocomplete="current-password" placeholder="Your password">
            @if (Route::has('password.request'))
                <x-slot:labelAside>
                    <a href="{{ route('password.request') }}" wire:navigate class="text-xs font-medium text-accent hover:underline">Forgot password?</a>
                </x-slot:labelAside>
            @endif
        </x-admin.auth-password>

        <label class="toggle">
            <input type="checkbox" wire:model="remember"><span></span>
            Keep me signed in on this device
        </label>

        <x-admin.auth-submit target="login">Sign in</x-admin.auth-submit>
    </form>

    <p class="mt-8 flex items-center gap-2 text-xs text-subtle">
        <i class="icon icon-shield-lock" aria-hidden="true"></i>
        Access is limited to existing administrator accounts.
    </p>
</div>
