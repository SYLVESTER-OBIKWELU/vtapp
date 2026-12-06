<x-admin.settings-layout heading="Password" subheading="Use a long, random password that you do not use anywhere else.">
    <form wire:submit="updatePassword" class="max-w-lg space-y-5" novalidate>
        <div>
            <label class="field-label" for="current_password">Current password</label>
            <input id="current_password" type="password" wire:model="current_password" class="field" required autocomplete="current-password">
            @error('current_password') <span class="field-error">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="field-label" for="password">New password</label>
            <input id="password" type="password" wire:model="password" class="field" required autocomplete="new-password">
            @error('password') <span class="field-error">{{ $message }}</span> @enderror
        </div>
        <div>
            <label class="field-label" for="password_confirmation">Confirm new password</label>
            <input id="password_confirmation" type="password" wire:model="password_confirmation" class="field" required autocomplete="new-password">
        </div>
        <div class="pt-1">
            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="updatePassword">
                <i class="icon icon-arrow-repeat animate-spin" wire:loading wire:target="updatePassword" aria-hidden="true"></i>
                Update password
            </button>
        </div>
    </form>
</x-admin.settings-layout>
