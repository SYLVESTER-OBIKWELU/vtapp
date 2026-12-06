<div>
    <x-admin.auth-header icon="icon-shield-check" title="Confirm your password" description="This is a secure area. Please confirm your password before continuing." />

    <x-admin.auth-status :status="session('status')" />

    <form wire:submit="confirmPassword" class="space-y-5" novalidate>
        <x-admin.auth-password id="password" wire:model="password" autocomplete="current-password" placeholder="Your password" autofocus />

        <x-admin.auth-submit target="confirmPassword" icon="icon-check2">Confirm</x-admin.auth-submit>
    </form>
</div>
