<div wire:init="syncIfStale" @if ($configured && $syncing) wire:poll.3s="checkSync" @elseif ($configured) wire:poll.120s.visible="sync(true)" @endif>
    <x-admin.page-header title="Inbox" :subtitle="$configured ? 'Mail sent to ' . $mailboxEmail . ', synced from your mail server.' : 'Read and reply to your mailbox from the admin panel.'">
        <x-slot:actions>
            @if ($configured)
                <span class="hidden text-xs text-subtle sm:inline" title="Last synced">
                    @if ($syncing)
                        <span class="inline-flex items-center gap-2"><span class="spinner spinner-sm"></span> Checking for mail…</span>
                    @else
                        {{ $lastSync ? 'Synced ' . \Illuminate\Support\Carbon::parse($lastSync)->diffForHumans() : 'Not synced yet' }}
                    @endif
                </span>
                <button type="button" class="btn btn-secondary" wire:click="sync"><i class="icon icon-arrow-clockwise" aria-hidden="true"></i> Refresh</button>
            @endif
            <a href="{{ route('admin.compose') }}" wire:navigate class="btn btn-primary"><i class="icon icon-pencil-square" aria-hidden="true"></i> Compose</a>
        </x-slot:actions>
    </x-admin.page-header>

    @if (! $configured)
        <section class="card">
            <x-admin.empty icon="icon-envelope-at" title="Connect your mailbox" text="Add your Hostinger mailbox details to the server's .env file, then reload this page. The password stays on the server and is never stored in the code.">
                <pre class="mx-auto max-w-md overflow-x-auto rounded-lg border border-line bg-surface p-4 text-left font-mono text-xs leading-relaxed text-fg">IMAP_HOST=imap.hostinger.com
IMAP_PORT=993
IMAP_ENCRYPTION=ssl
IMAP_USERNAME=hello@vtapp.com.ng
IMAP_PASSWORD=your-mailbox-password</pre>
                <p class="mt-3 text-xs text-subtle">Then run <code class="font-mono">php artisan config:clear &amp;&amp; php artisan optimize</code> on the server.</p>
            </x-admin.empty>
        </section>
    @else
        @if ($syncError)
            <div class="mb-4 flex items-start gap-3 rounded-lg border border-red-500/25 bg-red-500/5 p-3.5 text-sm text-red-700 dark:text-red-400" role="alert">
                <i class="icon icon-exclamation-triangle mt-0.5" aria-hidden="true"></i>
                <p><span class="font-medium">Could not reach the mail server.</span> {{ \Illuminate\Support\Str::limit($syncError, 200) }}</p>
            </div>
        @endif

        <section class="card overflow-clip">
            {{-- Toolbar --}}
            <div class="flex flex-col gap-3 border-b border-line p-3 sm:px-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="seg overflow-x-auto" role="tablist" aria-label="Folders">
                    @foreach (\App\Models\InboxFolder::LABELS as $key => [$label, $icon])
                        @php $f = $folders->get($key); @endphp
                        @if ($f || $key === 'inbox')
                            <button type="button" role="tab" wire:click="$set('folder', '{{ $key }}')" aria-pressed="{{ $folder === $key ? 'true' : 'false' }}" class="whitespace-nowrap">
                                <i class="icon {{ $icon }} mr-1.5" aria-hidden="true"></i>{{ $label }}
                                @if ($f && $f->unread && $key !== 'sent')
                                    <span class="ml-1 rounded-full bg-accent px-1.5 py-0.5 text-[0.6875rem] font-semibold text-white tabular-nums">{{ $f->unread }}</span>
                                @endif
                            </button>
                        @endif
                    @endforeach
                </div>
                <div class="flex items-center gap-3">
                    <x-admin.search wire:model.live.debounce.300ms="search" placeholder="Search mail" />
                    <label class="toggle whitespace-nowrap text-sm"><input type="checkbox" wire:model.live="unreadOnly"><span></span> Unread</label>
                </div>
            </div>

            <div @class(['inbox-grid grid min-h-[32rem]', 'has-message' => $message])>
                {{-- Message list --}}
                <div @class(['inbox-list border-line lg:border-r', 'hidden lg:block' => $message])>
                    <div wire:loading.delay.class="opacity-60" wire:target="folder,search,unreadOnly,gotoPage,nextPage,previousPage" class="transition-opacity">
                        @forelse ($threads as $row)
                            @php
                                $item = $latest[$row->last_id] ?? null;
                                $info = $item?->thread_id ? ($threadInfo[$item->thread_id] ?? null) : null;
                                $count = $info['count'] ?? 1;
                                $isSent = $folder === 'sent';
                                $isDraft = $folder === 'drafts';
                                $unread = ! $isSent && ! $isDraft && (int) $row->unread > 0;
                                $who = $isSent || $isDraft ? 'To: ' . ($item?->recipient ?? '—') : ($info['people'] ?? $item?->sender);
                                $when = $item?->sent_at;
                            @endphp
                            @continue(! $item)
                            <div wire:key="t-{{ $item->id }}" @class(['group relative flex w-full gap-3 border-b border-line px-4 py-3.5 transition-colors hover:bg-surface/70', 'bg-accent-soft/50' => $message && $conversation->contains('id', $item->id)])>
                                @if ($isDraft)
                                    <a href="{{ route('admin.compose', ['draft' => $item->id]) }}" wire:navigate class="absolute inset-0" aria-label="Open draft {{ $item->subject }}"></a>
                                @else
                                    <button type="button" wire:click="open({{ $item->id }})" class="absolute inset-0" aria-label="Open conversation {{ $item->subject }}"></button>
                                @endif
                                <span @class(['mt-1.5 size-2 shrink-0 rounded-full', 'bg-accent' => $unread, 'bg-transparent' => ! $unread]) aria-hidden="true"></span>
                                <span class="pointer-events-none min-w-0 flex-1">
                                    <span class="flex items-baseline justify-between gap-2">
                                        <span @class(['truncate text-sm text-fg', 'font-semibold' => $unread, 'font-medium' => ! $unread])>
                                            @if ($isDraft)<span class="mr-1 text-red-600 dark:text-red-400">Draft</span>@endif{{ $who }}
                                            @if ($count > 1)<span class="ml-1 text-xs font-normal text-subtle tabular-nums">{{ $count }}</span>@endif
                                        </span>
                                        <span class="shrink-0 text-xs text-subtle" title="{{ $when?->format('j M Y, g:i A') }}">
                                            {{ $when?->isToday() ? $when->format('g:i A') : $when?->format($when?->isCurrentYear() ? 'j M' : 'j M Y') }}
                                        </span>
                                    </span>
                                    <span @class(['mt-0.5 flex items-center gap-1.5 truncate text-sm', 'font-medium text-fg' => $unread, 'text-muted' => ! $unread])>
                                        @if ($item->answered && ! $isDraft)<i class="icon icon-reply-fill text-xs text-subtle" title="Replied" aria-label="Replied"></i>@endif
                                        <span class="truncate">{{ $item->subject ?: '(no subject)' }}</span>
                                    </span>
                                    <span class="mt-0.5 flex items-center gap-1.5 text-xs text-subtle">
                                        @if ($item->attachments)<i class="icon icon-paperclip" aria-label="Has attachments"></i>@endif
                                        <span class="truncate">{{ $item->snippet }}</span>
                                    </span>
                                </span>
                                @if ($isDraft)
                                    <button type="button" class="icon-btn icon-btn-danger relative z-10 -mr-1 self-center opacity-0 group-hover:opacity-100 focus:opacity-100"
                                        wire:click="deleteDraft({{ $item->id }})" wire:confirm="Delete this draft? It is also removed from your mailbox." title="Delete draft">
                                        <i class="icon icon-trash3" aria-hidden="true"></i>
                                    </button>
                                @endif
                            </div>
                        @empty
                            <x-admin.empty :icon="$current ? ($folder === 'drafts' ? 'icon-pencil' : 'icon-inbox') : 'icon-arrow-repeat'"
                                :title="! $current ? 'Fetching your mailbox…' : ($search || $unreadOnly ? 'No messages match' : ($folder === 'drafts' ? 'No drafts' : 'This folder is empty'))"
                                :text="! $current ? 'The first sync can take up to a minute.' : ($folder === 'drafts' ? 'Use Save draft in Compose to keep an email for later.' : null)" />
                        @endforelse
                        @if ($threads->hasPages())
                            {{ $threads->onEachSide(0)->links('components.admin.pagination') }}
                        @endif
                    </div>
                </div>

                {{-- Reader --}}
                <div @class(['inbox-reader min-w-0', 'hidden lg:block' => ! $message])>
                    @if ($message)
                        <article wire:key="reader-{{ $message->id }}">
                            <div class="flex items-start gap-3 border-b border-line px-5 py-4">
                                <button type="button" class="icon-btn -ml-2 lg:hidden" wire:click="back" aria-label="Back to list"><i class="icon icon-arrow-left" aria-hidden="true"></i></button>
                                <div class="min-w-0 flex-1">
                                    <h2 class="text-lg font-semibold leading-snug text-fg" style="text-wrap: balance">{{ $message->subject ?: '(no subject)' }}</h2>
                                    <p class="mt-1 text-xs text-subtle">{{ $conversation->count() }} {{ \Illuminate\Support\Str::plural('message', $conversation->count()) }} in this conversation</p>
                                </div>
                                <div class="flex shrink-0 items-center gap-1">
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
                                            @if ($mode === 'forward')
                                                @if ($targetMsg->attachments)
                                                    <label class="toggle text-sm"><input type="checkbox" wire:model="withAttachments"><span></span> Include {{ count($targetMsg->attachments) }} {{ \Illuminate\Support\Str::plural('attachment', count($targetMsg->attachments)) }}</label>
                                                @else
                                                    <p class="text-xs text-subtle"><i class="icon icon-info-circle mr-1" aria-hidden="true"></i>The original message is included below your note.</p>
                                                @endif
                                            @else
                                                <label class="toggle text-sm"><input type="checkbox" wire:model="quote"><span></span> Include the original message</label>
                                            @endif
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
            </div>
        </section>
    @endif
</div>
