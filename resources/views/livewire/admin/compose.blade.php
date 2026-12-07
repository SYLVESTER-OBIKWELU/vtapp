<div @if ($pending) wire:poll.4s @endif>
    <x-admin.page-header title="Compose email" subtitle="Send a branded email to one person, a group with CC/BCC, or a private copy to each recipient." />

    <form wire:submit="send" class="grid gap-4 xl:grid-cols-3" novalidate>
        {{-- Composer --}}
        <section class="card xl:col-span-2" aria-label="Email">
            <div class="space-y-5 p-5 sm:p-6">
                {{-- Recipients --}}
                <div>
                    <div class="mb-1.5 flex items-center justify-between gap-3">
                        <label class="field-label mb-0" for="to-input">To</label>
                        <div class="flex items-center gap-3 text-xs">
                            @if ($mode === 'single')
                                <button type="button" class="font-medium text-accent hover:underline" wire:click="$toggle('showCopies')">{{ $showCopies ? 'Hide CC / BCC' : 'Add CC / BCC' }}</button>
                            @endif
                            @if (count($to) || count($cc) || count($bcc))
                                <button type="button" class="font-medium text-muted hover:text-fg" wire:click="clearRecipients">Clear</button>
                            @endif
                        </div>
                    </div>
                    <x-admin.email-chips wire:model="to" suggest placeholder="Start typing a name or email, or paste a list" />
                    <span class="field-hint" x-data><span x-text="($wire.to || []).length + (($wire.to || []).length === 1 ? ' recipient' : ' recipients')">{{ count($to) }} recipients</span>. Press Enter or comma after each address; pasted lists are split automatically.</span>
                    @error('to') <span class="field-error">{{ $message }}</span> @enderror
                    @error('to.*') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                @if ($mode === 'single' && $showCopies)
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="field-label">CC <span class="font-normal text-subtle">(visible to everyone)</span></label>
                            <x-admin.email-chips wire:model="cc" suggest placeholder="Add CC" />
                            @error('cc.*') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="field-label">BCC <span class="font-normal text-subtle">(hidden)</span></label>
                            <x-admin.email-chips wire:model="bcc" suggest placeholder="Add BCC" />
                            @error('bcc.*') <span class="field-error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                @endif

                {{-- Delivery mode --}}
                <fieldset>
                    <legend class="field-label">Delivery</legend>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ([
                            'single' => ['icon-people', 'One email', 'Everyone receives the same email and can see the To and CC addresses.'],
                            'individual' => ['icon-person-lines-fill', 'Individual copies (bulk)', 'Each recipient gets a private copy. Best for announcements and large lists.'],
                        ] as $value => [$icon, $label, $text])
                            <label @class(['flex cursor-pointer gap-3 rounded-lg border p-3.5 transition-colors', 'border-accent bg-accent-soft/60' => $mode === $value, 'border-line hover:border-line-strong' => $mode !== $value])>
                                <input type="radio" wire:model.live="mode" value="{{ $value }}" class="sr-only">
                                <i class="icon {{ $icon }} mt-0.5 text-lg {{ $mode === $value ? 'text-accent' : 'text-subtle' }}" aria-hidden="true"></i>
                                <span>
                                    <span class="block text-sm font-medium text-fg">{{ $label }}</span>
                                    <span class="mt-0.5 block text-xs leading-relaxed text-muted">{{ $text }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div>
                    <label class="field-label" for="subject">Subject</label>
                    <input id="subject" type="text" wire:model="subject" class="field" placeholder="What is this email about?" maxlength="200">
                    @error('subject') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div>
                    <span class="field-label">Message</span>
                    <x-admin.editor wire:model="body" uploads tall placeholder="Write your email. Use the toolbar for headings, lists, links and images." />
                    @error('body') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <details class="group rounded-lg border border-line" @if ($ctaText || $ctaLink || $errors->has('cta*')) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between px-4 py-3 text-sm font-medium text-fg">
                        <span><i class="icon icon-sliders mr-2 text-subtle" aria-hidden="true"></i> Options</span>
                        <i class="icon icon-chevron-down text-subtle transition-transform group-open:rotate-180" aria-hidden="true"></i>
                    </summary>
                    <div class="space-y-4 border-t border-line px-4 py-4">
                        @if ($useTemplate)
                            <label class="toggle">
                                <input type="checkbox" wire:model="greeting"><span></span>
                                Start with "Hello," above the message
                            </label>
                        @endif
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label class="field-label" for="ctaText">Button text</label>
                                <input id="ctaText" type="text" wire:model="ctaText" class="field" placeholder="e.g. View proposal">
                                @error('ctaText') <span class="field-error">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="field-label" for="ctaLink">Button link</label>
                                <input id="ctaLink" type="url" wire:model="ctaLink" class="field" placeholder="https://">
                                @error('ctaLink') <span class="field-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </details>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-line bg-surface/60 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 rounded-b-xl">
                <div class="min-w-0">
                    <label class="toggle">
                        <input type="checkbox" wire:model.live="useTemplate"><span></span>
                        Use the VTAPP email template
                    </label>
                    <p class="mt-1 text-xs text-subtle">
                        Sent from {{ $fromAddress }}
                        {{ $useTemplate ? 'with the VTAPP email design. Light and dark mode supported.' : 'as a plain email, just your message, like any mail app.' }}
                    </p>
                </div>
                <div class="flex flex-wrap justify-end gap-2">
                    <button type="button" class="btn btn-ghost" wire:click="saveDraft" title="Save to your mailbox's Drafts folder">
                        <i class="icon icon-pencil" aria-hidden="true"></i> {{ $draftId ? 'Update draft' : 'Save draft' }}
                    </button>
                    <button type="button" class="btn btn-secondary" wire:click="preview" wire:loading.attr="disabled" wire:target="preview">
                        <i class="icon icon-eye" aria-hidden="true"></i> Preview
                    </button>
                    <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="send">
                        <i class="icon icon-send" wire:loading.remove wire:target="send" aria-hidden="true"></i>
                        <i class="icon icon-arrow-repeat animate-spin" wire:loading wire:target="send" aria-hidden="true"></i>
                        Send{{ $mode === 'individual' && count($to) > 1 ? ' ' . count($to) . ' emails' : '' }}
                    </button>
                </div>
            </div>
        </section>

        {{-- Quick recipients --}}
        <aside class="space-y-4">
            @if ($isDefaultMailbox)
            <section class="card p-5">
                <h2 class="text-sm font-semibold text-fg">Add a group</h2>
                <p class="mt-1 text-xs text-muted">Adds every address in the list to <em>To</em> and switches to individual copies, so addresses stay private.</p>
                <div class="mt-4 space-y-2">
                    @foreach ([
                        'subscribers' => ['icon-envelope-paper', 'Newsletter subscribers'],
                        'contacts' => ['icon-chat-square-text', 'Everyone who sent an enquiry'],
                    ] as $key => [$icon, $label])
                        <button type="button" wire:click="addAudience('{{ $key }}')" @disabled(! $audiences[$key])
                            class="flex w-full items-center gap-3 rounded-lg border border-line px-3.5 py-3 text-left transition-colors hover:border-line-strong hover:bg-surface disabled:opacity-50">
                            <i class="icon {{ $icon }} text-accent" aria-hidden="true"></i>
                            <span class="flex-1 text-sm font-medium text-fg">{{ $label }}</span>
                            <span class="badge badge-neutral tabular-nums">{{ number_format($audiences[$key]) }}</span>
                        </button>
                    @endforeach
                </div>
            </section>
            @endif
            <section class="card p-5 text-sm text-muted">
                <h2 class="text-sm font-semibold text-fg">Tips</h2>
                <ul class="mt-3 space-y-2.5">
                    <li class="flex gap-2.5"><i class="icon icon-image mt-0.5 text-accent" aria-hidden="true"></i> Images you insert are uploaded and hosted for you (up to 4 MB each).</li>
                    <li class="flex gap-2.5"><i class="icon icon-shield-check mt-0.5 text-accent" aria-hidden="true"></i> Use BCC or individual copies when recipients should not see each other.</li>
                    <li class="flex gap-2.5"><i class="icon icon-lightning-charge mt-0.5 text-accent" aria-hidden="true"></i> Emails send in the background; you can keep working while they go out.</li>
                </ul>
            </section>
        </aside>
    </form>

    {{-- History --}}
    <section class="card mt-6" aria-labelledby="sent-title">
        <div class="flex items-center justify-between border-b border-line px-5 py-4">
            <h2 id="sent-title" class="text-sm font-semibold text-fg">Sent from the panel</h2>
            @if ($pending)
                <span class="badge badge-amber badge-dot">Delivering…</span>
            @endif
        </div>
        @if ($history->count())
            {{-- Phones: a stacked list instead of a wide table --}}
            <ul class="divide-y divide-line sm:hidden">
                @foreach ($history as $email)
                    <li wire:key="email-m-{{ $email->id }}" class="flex items-start gap-3 px-4 py-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="min-w-0 flex-1 truncate text-sm font-medium text-fg">{{ $email->subject }}</span>
                                @include('livewire.admin.partials.email-status', ['status' => $email->status])
                            </div>
                            <p class="mt-0.5 truncate text-xs text-muted">
                                {{ collect($email->to)->take(2)->implode(', ') }}@if ($email->recipient_count > 2) +{{ $email->recipient_count - min(2, count($email->to)) }} more @endif
                            </p>
                            <p class="mt-0.5 text-xs text-subtle">
                                {{ ucfirst($email->type) }}{{ $email->mode === 'individual' ? ' · bulk' : '' }} · {{ $email->created_at->format('j M, g:i A') }}
                                @if ($email->failed_count)<span class="text-red-600 dark:text-red-400"> · {{ $email->failed_count }} failed</span>@endif
                            </p>
                        </div>
                        <div class="flex shrink-0 items-center">
                            <button type="button" class="icon-btn" wire:click="openEmail({{ $email->id }})" title="View"><i class="icon icon-eye" aria-hidden="true"></i></button>
                            <button type="button" class="icon-btn" wire:click="resend({{ $email->id }})" title="Send again"><i class="icon icon-arrow-repeat" aria-hidden="true"></i></button>
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class="table-wrap max-sm:hidden">
                <table class="adm-table">
                    <thead>
                        <tr><th>Subject</th><th>Recipients</th><th>Type</th><th>Status</th><th>Sent</th><th class="text-right">Actions</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($history as $email)
                            <tr wire:key="email-{{ $email->id }}">
                                <td class="max-w-xs"><span class="block truncate font-medium text-fg">{{ $email->subject }}</span></td>
                                <td>
                                    <span class="block max-w-[14rem] truncate">{{ collect($email->to)->take(2)->implode(', ') }}</span>
                                    @if ($email->recipient_count > 2)<span class="text-xs text-subtle">+{{ $email->recipient_count - min(2, count($email->to)) }} more</span>@endif
                                </td>
                                <td><span class="badge badge-neutral">{{ ucfirst($email->type) }}{{ $email->mode === 'individual' ? ' · bulk' : '' }}</span></td>
                                <td>
                                    @include('livewire.admin.partials.email-status', ['status' => $email->status])
                                    @if ($email->failed_count)<span class="mt-1 block text-xs text-red-600 dark:text-red-400">{{ $email->failed_count }} failed</span>@endif
                                </td>
                                <td class="whitespace-nowrap text-xs">{{ $email->created_at->format('j M Y, g:i A') }}</td>
                                <td class="whitespace-nowrap text-right">
                                    <button type="button" class="icon-btn" wire:click="openEmail({{ $email->id }})" title="View"><i class="icon icon-eye" aria-hidden="true"></i></button>
                                    <button type="button" class="icon-btn" wire:click="resend({{ $email->id }})" title="Send again"><i class="icon icon-arrow-repeat" aria-hidden="true"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $history->links('components.admin.pagination') }}
        @else
            <x-admin.empty icon="icon-send" title="Nothing sent yet" text="Emails you send from here, replies and newsletters are logged with their delivery status." />
        @endif
    </section>

    {{-- Preview --}}
    <x-admin.modal :show="(bool) $previewHtml" close="closePreview" title="Preview" subtitle="{{ $subject }}" width="max-w-3xl">
        <iframe class="h-[70vh] w-full rounded-lg border border-line bg-white" srcdoc="{{ $previewHtml }}" title="Email preview"></iframe>
        <x-slot:footer>
            <button type="button" class="btn btn-secondary" wire:click="closePreview">Keep editing</button>
            <button type="button" class="btn btn-primary" wire:click="send"><i class="icon icon-send" aria-hidden="true"></i> Send now</button>
        </x-slot:footer>
    </x-admin.modal>

    {{-- Sent email details --}}
    <x-admin.modal :show="(bool) $viewingEmail" close="closeView" :title="$viewingEmail?->subject" width="max-w-3xl">
        @if ($viewingEmail)
            <dl class="grid gap-x-6 gap-y-2 text-sm sm:grid-cols-[7rem_1fr]">
                <dt class="text-subtle">To</dt><dd class="break-words text-fg">{{ implode(', ', $viewingEmail->to ?? []) }}</dd>
                @if ($viewingEmail->cc)<dt class="text-subtle">CC</dt><dd class="break-words text-fg">{{ implode(', ', $viewingEmail->cc) }}</dd>@endif
                @if ($viewingEmail->bcc)<dt class="text-subtle">BCC</dt><dd class="break-words text-fg">{{ implode(', ', $viewingEmail->bcc) }}</dd>@endif
                <dt class="text-subtle">Delivery</dt><dd class="text-fg">{{ $viewingEmail->mode === 'individual' ? 'Individual copies' : 'One email' }} · {{ $viewingEmail->sent_count }} of {{ $viewingEmail->recipient_count }} delivered</dd>
                <dt class="text-subtle">Status</dt><dd>@include('livewire.admin.partials.email-status', ['status' => $viewingEmail->status])</dd>
            </dl>
            @if ($viewingEmail->failures)
                <div class="mt-4 rounded-lg border border-red-500/25 bg-red-500/5 p-3 text-xs text-red-700 dark:text-red-400">
                    <p class="font-medium">Failed recipients</p>
                    <ul class="mt-1 space-y-0.5">
                        @foreach (collect($viewingEmail->failures)->take(20) as $f)<li>{{ $f['email'] }}: {{ \Illuminate\Support\Str::limit($f['error'], 120) }}</li>@endforeach
                    </ul>
                </div>
            @endif
            <div class="prose-mail mt-5 rounded-lg border border-line bg-surface/50 p-5 text-sm leading-relaxed text-muted">{!! \App\Support\EmailHtml::clean($viewingEmail->body) !!}</div>
        @endif
        <x-slot:footer>
            <button type="button" class="btn btn-secondary" wire:click="closeView">Close</button>
            @if ($viewingEmail)
                <button type="button" class="btn btn-primary" wire:click="resend({{ $viewingEmail->id }})"><i class="icon icon-arrow-repeat" aria-hidden="true"></i> Use again</button>
            @endif
        </x-slot:footer>
    </x-admin.modal>
</div>
