{{-- Conversation reader (InboxReader). Opening a conversation only re-renders this part. --}}
<div>
        @if ($message)
            <article wire:key="reader-{{ $message->id }}">
                <div class="flex flex-wrap items-start gap-3 border-b border-line px-5 py-4">
                    <button type="button" class="icon-btn -ml-2 lg:hidden" wire:click="back" aria-label="Back to list"><i class="icon icon-arrow-left" aria-hidden="true"></i></button>
                    <div class="min-w-0 flex-1">
                        <h2 class="text-lg font-semibold leading-snug text-fg" style="text-wrap: balance">{{ $message->subject ?: '(no subject)' }}</h2>
                        <p class="mt-1 text-xs text-subtle">{{ $conversation->count() }} {{ \Illuminate\Support\Str::plural('message', $conversation->count()) }} in this conversation</p>
                    </div>
                    <div class="flex w-full shrink-0 items-center justify-end gap-1 sm:w-auto">
                        <button type="button" class="icon-btn hidden lg:inline-flex" data-inbox-wide-toggle title="Widescreen" aria-label="Toggle widescreen reading">
                            <i class="icon icon-arrows-angle-expand inbox-wide-off" aria-hidden="true"></i>
                            <i class="icon icon-arrows-angle-contract inbox-wide-on" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="icon-btn" wire:click="reply" title="Reply to the latest message"><i class="icon icon-reply" aria-hidden="true"></i></button>
                        <button type="button" class="icon-btn" wire:click="reply(true)" title="Reply all"><i class="icon icon-reply-all" aria-hidden="true"></i></button>
                        <button type="button" class="icon-btn" wire:click="forward" title="Forward"><i class="icon icon-forward" aria-hidden="true"></i></button>
                        <button type="button" class="icon-btn" wire:click="toggleSeen({{ $conversation->last()->id }})" title="Mark as unread"><i class="icon icon-envelope" aria-hidden="true"></i></button>
                    </div>
                </div>

                {{-- Conversation: earlier messages collapsed, the latest (and unread) open --}}
                @foreach ($conversation as $msg)
                    @php
                        $mine = strtolower((string) $msg->from_email) === strtolower((string) $mailboxEmail);
                        $name = $mine ? 'Me' : ($msg->from_name ?: $msg->from_email);
                    @endphp
                    <section wire:key="cv-{{ $msg->id }}" x-data="{ open: @js($loop->last || ! $msg->seen) }" class="border-b border-line">
                        <button type="button" x-on:click="open = !open" :aria-expanded="open" class="flex w-full items-start gap-3 px-5 py-3 text-left transition-colors hover:bg-surface/60">
                            <span @class(['flex size-9 shrink-0 items-center justify-center rounded-full text-sm font-semibold uppercase', 'bg-accent text-white' => $mine, 'bg-accent-soft text-accent' => ! $mine])>{{ mb_substr($name, 0, 1) }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="flex items-baseline justify-between gap-3">
                                    <span class="truncate text-sm font-medium text-fg">{{ $name }}
                                        @if (! $mine && $msg->from_name)<span class="font-normal text-subtle">&lt;{{ $msg->from_email }}&gt;</span>@endif
                                        @if ($msg->folder?->key === 'sent' && ! $mine)<span class="badge badge-neutral ml-1">Sent</span>@endif
                                    </span>
                                    <span class="shrink-0 text-xs text-subtle" title="{{ $msg->sent_at?->format('l j F Y, g:i A') }}">{{ $msg->sent_at?->format('j M Y, g:i A') }}</span>
                                </span>
                                <span x-show="!open" class="block truncate text-xs text-muted">{{ $msg->snippet }}</span>
                                <span x-show="open" x-cloak class="block truncate text-xs text-muted">
                                    To: {{ collect($msg->to)->map(fn ($a) => $a['name'] ?: $a['email'])->implode(', ') ?: '—' }}@if ($msg->cc) · CC: {{ collect($msg->cc)->map(fn ($a) => $a['name'] ?: $a['email'])->implode(', ') }}@endif
                                </span>
                            </span>
                        </button>

                        <div x-show="open" x-cloak>
                            @if ($msg->attachments)
                                <div class="flex flex-wrap gap-2 px-5 pb-3 pl-[4.25rem]">
                                    @foreach ($msg->attachments as $file)
                                        <a href="{{ route('admin.inbox.attachment', [$msg, $file['index']]) }}" class="inline-flex max-w-xs items-center gap-2 rounded-lg border border-line bg-surface px-3 py-2 text-xs transition-colors hover:border-line-strong">
                                            <i class="icon icon-file-earmark-arrow-down text-accent" aria-hidden="true"></i>
                                            <span class="truncate font-medium text-fg">{{ $file['name'] }}</span>
                                            <span class="shrink-0 text-subtle">{{ ($file['size'] ?? 0) >= 1048576 ? number_format($file['size'] / 1048576, 1) . ' MB' : max(1, round(($file['size'] ?? 0) / 1024)) . ' KB' }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Body: sandboxed (no scripts), links open in a new tab --}}
                            <div wire:ignore wire:key="body-{{ $msg->id }}" class="bg-raised"
                                x-data="mailFrame(@js(\App\Services\Inbox::displayHtml($msg)))" :style="themed ? '' : 'background:#fff'">
                                <div class="flex items-center justify-end gap-2 border-y border-line bg-surface px-5 py-1.5 text-xs text-muted">
                                    <button type="button" class="hover:text-fg" x-on:click="images = !images" x-text="images ? 'Hide images' : 'Show images'"></button>
                                </div>
                                <iframe x-ref="frame" :srcdoc="doc()" x-on:load="fit(); setTimeout(() => fit(), 400)" x-effect="open && $nextTick(() => fit())" title="Message from {{ $name }}"
                                    sandbox="allow-same-origin allow-popups allow-popups-to-escape-sandbox" referrerpolicy="no-referrer"
                                    class="block min-h-40 w-full border-0"></iframe>
                            </div>

                            <div class="flex flex-wrap gap-1 px-5 py-2.5">
                                <button type="button" class="btn btn-ghost btn-sm" wire:click="reply(false, {{ $msg->id }})"><i class="icon icon-reply" aria-hidden="true"></i> Reply</button>
                                @if (count($msg->to ?? []) + count($msg->cc ?? []) > 1)
                                    <button type="button" class="btn btn-ghost btn-sm" wire:click="reply(true, {{ $msg->id }})"><i class="icon icon-reply-all" aria-hidden="true"></i> Reply all</button>
                                @endif
                                <button type="button" class="btn btn-ghost btn-sm" wire:click="forward({{ $msg->id }})"><i class="icon icon-forward" aria-hidden="true"></i> Forward</button>
                            </div>
                        </div>
                    </section>
                @endforeach

                {{-- Reply --}}
                <div class="border-t border-line p-5">
                    @if ($replying)
                        <form wire:submit="sendReply" class="space-y-4" novalidate>
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-semibold text-fg">
                                    <i class="icon {{ $mode === 'forward' ? 'icon-forward' : 'icon-reply' }} mr-1.5 text-accent" aria-hidden="true"></i>{{ $mode === 'forward' ? 'Forward' : 'Reply' }}
                                </h3>
                                <button type="button" class="icon-btn" wire:click="closeReply" aria-label="Discard reply"><i class="icon icon-x-lg" aria-hidden="true"></i></button>
                            </div>
                            <div class="grid gap-3 sm:grid-cols-[3rem_1fr] sm:items-start">
                                <span class="field-label pt-2.5">To</span>
                                <div>
                                    <x-admin.email-chips wire:model="to" suggest placeholder="Add recipient" />
                                    @error('to') <span class="field-error">{{ $message }}</span> @enderror
                                    @error('to.*') <span class="field-error">{{ $message }}</span> @enderror
                                </div>
                                <span class="field-label pt-2.5">CC</span>
                                <div>
                                    <x-admin.email-chips wire:model="cc" suggest placeholder="Add CC (optional)" />
                                    @error('cc.*') <span class="field-error">{{ $message }}</span> @enderror
                                </div>
                                <span class="field-label pt-2.5">Subject</span>
                                <div>
                                    <input type="text" wire:model="subject" class="field" maxlength="200">
                                    @error('subject') <span class="field-error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div>
                                <x-admin.editor wire:model="body" uploads :placeholder="$mode === 'forward' ? 'Add a note above the forwarded message (optional)…' : 'Write your reply…'" />
                                @error('body') <span class="field-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                @php $targetMsg = $conversation->firstWhere('id', $targetId) ?? $message; @endphp
                                <div class="flex flex-col gap-2">
                                <label class="toggle text-sm"><input type="checkbox" wire:model="useTemplate"><span></span> Use the VTAPP email template</label>
                                @if ($mode === 'forward')
                                    @if ($targetMsg->attachments)
                                        <label class="toggle text-sm"><input type="checkbox" wire:model="withAttachments"><span></span> Include {{ count($targetMsg->attachments) }} {{ \Illuminate\Support\Str::plural('attachment', count($targetMsg->attachments)) }}</label>
                                    @else
                                        <p class="text-xs text-subtle"><i class="icon icon-info-circle mr-1" aria-hidden="true"></i>The original message is included below your note.</p>
                                    @endif
                                @else
                                    <label class="toggle text-sm"><input type="checkbox" wire:model="quote"><span></span> Include the original message</label>
                                @endif
                                </div>
                                <div class="flex gap-2">
                                    <button type="button" class="btn btn-secondary" wire:click="closeReply">Discard</button>
                                    <button type="submit" class="btn btn-primary"><i class="icon icon-send" aria-hidden="true"></i> {{ $mode === 'forward' ? 'Forward' : 'Send reply' }}</button>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="flex flex-wrap gap-2">
                            <button type="button" class="btn btn-secondary" wire:click="reply"><i class="icon icon-reply" aria-hidden="true"></i> Reply</button>
                            @if (count($message->to ?? []) + count($message->cc ?? []) > 1)
                                <button type="button" class="btn btn-secondary" wire:click="reply(true)"><i class="icon icon-reply-all" aria-hidden="true"></i> Reply all</button>
                            @endif
                            <button type="button" class="btn btn-secondary" wire:click="forward"><i class="icon icon-forward" aria-hidden="true"></i> Forward</button>
                        </div>
                    @endif
                </div>
            </article>
        @else
            <x-admin.empty icon="icon-envelope-open" title="Select a message" text="Choose a message from the list to read and reply." class="h-full" />
        @endif
</div>
