<div class="relative px-3 pt-1" x-data="{ open: false }" x-on:keydown.escape.window="open = false" x-on:click.outside="open = false">
    @php $currentEmail = $current?->email ?? $defaultEmail; @endphp

    <button type="button" x-on:click="open = !open" :aria-expanded="open" aria-haspopup="listbox" title="Switch mailbox"
        class="adm-mbx-button flex w-full items-center gap-3 rounded-lg border border-white/10 bg-white/[0.05] px-3 py-2.5 text-left transition-colors hover:bg-white/[0.09]">
        <span class="flex size-8 shrink-0 items-center justify-center rounded-md bg-accent/90 text-xs font-semibold uppercase text-white">{{ mb_substr($currentEmail ?: '?', 0, 1) }}</span>
        <span class="adm-collapse-hide min-w-0 flex-1">
            <span class="block text-[0.6875rem] font-medium uppercase tracking-[0.12em] text-white/45">{{ $current ? 'Mailbox' : 'Default mailbox' }}</span>
            <span class="block truncate text-sm font-medium text-white">{{ $current?->name ?: ($currentEmail ?: 'Not configured') }}</span>
        </span>
        <i class="adm-collapse-hide icon icon-chevron-expand text-white/50" aria-hidden="true"></i>
    </button>

    <div x-show="open" x-cloak x-transition.opacity.duration.120ms
        class="adm-mbx-menu absolute inset-x-3 top-full z-50 mt-1.5 overflow-hidden rounded-lg border border-line bg-raised text-fg shadow-xl" role="listbox">
        <p class="px-3 pb-1 pt-2.5 text-[0.6875rem] font-semibold uppercase tracking-[0.12em] text-subtle">Switch mailbox</p>
        <ul class="max-h-72 overflow-y-auto p-1">
            <li>
                <button type="button" wire:click="select(null)" role="option" @if (! $current) aria-selected="true" @endif
                    class="flex w-full items-center gap-3 rounded-md px-2.5 py-2 text-left transition-colors hover:bg-surface">
                    <i class="icon icon-house-door text-subtle" aria-hidden="true"></i>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-medium">{{ $defaultEmail ?: 'Default mailbox' }}</span>
                        <span class="block text-xs text-subtle">Default (.env)</span>
                    </span>
                    @if (! $current)<i class="icon icon-check2 text-accent" aria-hidden="true"></i>@endif
                </button>
            </li>
            @foreach ($mailboxes as $box)
                <li wire:key="mbx-{{ $box->id }}" class="group flex items-center">
                    <button type="button" wire:click="select({{ $box->id }})" role="option" @if ($current?->id === $box->id) aria-selected="true" @endif
                        class="flex min-w-0 flex-1 items-center gap-3 rounded-md px-2.5 py-2 text-left transition-colors hover:bg-surface">
                        <i class="icon icon-envelope text-subtle" aria-hidden="true"></i>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-medium">{{ $box->name ?: $box->email }}</span>
                            <span class="block truncate text-xs text-subtle">{{ $box->name ? $box->email . ' · ' : '' }}{{ $providers[$box->provider]['label'] ?? 'Custom server' }}</span>
                        </span>
                        @if ($current?->id === $box->id)<i class="icon icon-check2 text-accent" aria-hidden="true"></i>@endif
                    </button>
                    <button type="button" class="icon-btn icon-btn-danger mr-1 opacity-60 group-hover:opacity-100" title="Remove mailbox"
                        wire:click="remove({{ $box->id }})" wire:confirm="Remove {{ $box->email }} from the admin? Its synced copy is deleted here; nothing is deleted from the mail server.">
                        <i class="icon icon-x-lg text-xs" aria-hidden="true"></i>
                    </button>
                </li>
            @endforeach
        </ul>
        <div class="border-t border-line p-1">
            <button type="button" wire:click="openAdd" x-on:click="open = false"
                class="flex w-full items-center gap-3 rounded-md px-2.5 py-2 text-left text-sm font-medium text-accent transition-colors hover:bg-surface">
                <i class="icon icon-plus-lg" aria-hidden="true"></i> Add mailbox
            </button>
        </div>
    </div>

    {{-- Add mailbox (teleported so the sliding mobile sidebar cannot clip it) --}}
    @teleport('body')
        <div>
            <x-admin.modal :show="$adding" close="closeAdd" title="Add a mailbox" subtitle="Hostinger or any IMAP/SMTP provider" width="max-w-xl">
                <form id="add-mailbox" wire:submit="add" class="space-y-4" novalidate>
                    <div>
                        <label class="field-label" for="mbx-email">Email address</label>
                        <input id="mbx-email" type="email" wire:model="email" class="field" placeholder="name@yourdomain.com" autocomplete="off">
                        @error('email') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="field-label" for="mbx-name">Display name <span class="font-normal text-subtle">(optional)</span></label>
                        <input id="mbx-name" type="text" wire:model="name" class="field" placeholder="e.g. VTAPP Support" maxlength="80">
                        <span class="field-hint">Shown as the sender name on emails from this mailbox.</span>
                        @error('name') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="field-label" for="mbx-password">{{ $custom && $provider !== 'custom' && in_array($provider, ['gmail', 'yahoo', 'icloud'], true) ? 'App password' : 'Mailbox password' }}</label>
                        <input id="mbx-password" type="password" wire:model="password" class="field" autocomplete="new-password">
                        <span class="field-hint">We sign in to {{ $custom ? 'the IMAP and SMTP servers' : 'Hostinger mail' }} to confirm it works. Stored encrypted; never shown again.</span>
                        @error('password') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="rounded-lg border border-line">
                        <label class="toggle w-full px-4 py-3">
                            <input type="checkbox" wire:model.live="custom"><span></span>
                            <span class="min-w-0">
                                <span class="block text-sm font-medium text-fg">Use custom IMAP/SMTP settings</span>
                                <span class="block text-xs text-subtle">For Zoho, Gmail, Outlook and other providers. Off uses Hostinger.</span>
                            </span>
                        </label>

                        @if ($custom)
                            @php $preset = $providers[$provider] ?? null; @endphp
                            <div class="space-y-4 border-t border-line px-4 py-4">
                                <div>
                                    <label class="field-label" for="mbx-provider">Provider</label>
                                    <select id="mbx-provider" wire:model.live="provider" class="field">
                                        @foreach ($providers as $key => $p)
                                            @continue($key === 'hostinger')
                                            <option value="{{ $key }}">{{ $p['label'] }}</option>
                                        @endforeach
                                    </select>
                                    @if (! empty($preset['hint']))
                                        <span class="field-hint flex gap-1.5"><i class="icon icon-info-circle mt-0.5 shrink-0" aria-hidden="true"></i> {{ $preset['hint'] }}</span>
                                    @endif
                                    @error('provider') <span class="field-error">{{ $message }}</span> @enderror
                                </div>

                                @foreach (['imap' => ['Incoming mail (IMAP)', 'imap.example.com'], 'smtp' => ['Outgoing mail (SMTP)', 'smtp.example.com']] as $kind => [$heading, $example])
                                    <fieldset wire:key="mbx-{{ $kind }}">
                                        <legend class="field-label">{{ $heading }}</legend>
                                        <div class="grid grid-cols-2 gap-2 sm:grid-cols-[minmax(0,1fr)_5.5rem_8.5rem]">
                                            <input type="text" wire:model="{{ $kind }}Host" class="field col-span-2 sm:col-span-1" placeholder="{{ $example }}" aria-label="{{ strtoupper($kind) }} server" autocomplete="off" spellcheck="false">
                                            <input type="number" wire:model="{{ $kind }}Port" class="field" min="1" max="65535" aria-label="{{ strtoupper($kind) }} port">
                                            <select wire:model="{{ $kind }}Encryption" class="field" aria-label="{{ strtoupper($kind) }} encryption">
                                                <option value="ssl">SSL/TLS</option>
                                                <option value="starttls">STARTTLS</option>
                                                <option value="none">None</option>
                                            </select>
                                        </div>
                                        @error($kind . 'Host') <span class="field-error">{{ $message }}</span> @enderror
                                        @error($kind . 'Port') <span class="field-error">{{ $message }}</span> @enderror
                                    </fieldset>
                                @endforeach

                                <div>
                                    <label class="field-label" for="mbx-username">Login name <span class="font-normal text-subtle">(optional)</span></label>
                                    <input id="mbx-username" type="text" wire:model="username" class="field" placeholder="Same as the email address" autocomplete="off" spellcheck="false">
                                    <span class="field-hint">Only if your provider signs in with something other than the email address.</span>
                                    @error('username') <span class="field-error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        @endif
                    </div>
                </form>
                <x-slot:footer>
                    <button type="button" class="btn btn-secondary" wire:click="closeAdd">Cancel</button>
                    <button type="submit" form="add-mailbox" class="btn btn-primary"><i class="icon icon-shield-check" aria-hidden="true"></i> Verify and add</button>
                </x-slot:footer>
            </x-admin.modal>
        </div>
    @endteleport
</div>
