<section class="card border-red-500/30" aria-labelledby="danger-title">
    <div class="flex flex-col gap-4 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
        <div>
            <h2 id="danger-title" class="text-base font-semibold text-red-700 dark:text-red-400">Delete account</h2>
            <p class="mt-0.5 text-sm text-muted">Permanently delete your account. This cannot be undone.</p>
        </div>
        <button type="button" class="btn btn-danger shrink-0" wire:click="$set('confirming', true)">
            <i class="icon icon-trash3" aria-hidden="true"></i> Delete account
        </button>
    </div>

    <x-admin.modal :show="$confirming || $errors->has('password')" close="cancel" title="Delete your account?" width="max-w-lg">
        <form id="delete-account-form" wire:submit="deleteUser" class="space-y-4" novalidate>
            <p class="text-sm text-muted">Your account and its access to the admin panel will be permanently removed. Enter your password to confirm.</p>
            <div>
                <label class="field-label" for="delete-password">Password</label>
                <input id="delete-password" type="password" wire:model="password" class="field" autocomplete="current-password">
                @error('password') <span class="field-error">{{ $message }}</span> @enderror
            </div>
        </form>
        <x-slot:footer>
            <button type="button" class="btn btn-secondary" wire:click="cancel">Cancel</button>
            <button type="submit" form="delete-account-form" class="btn btn-danger" wire:loading.attr="disabled" wire:target="deleteUser">Delete account</button>
        </x-slot:footer>
    </x-admin.modal>
</section>
