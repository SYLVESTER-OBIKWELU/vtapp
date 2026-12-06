<div wire:init="syncIfStale" @if ($configured) wire:poll.120s.visible="sync(true)" @endif>
    <x-admin.page-header title="Inbox" :subtitle="$configured ? 'Mail sent to ' . config('inbox.username') . ', synced from your mail server.' : 'Read and reply to your mailbox from the admin panel.'">
        <x-slot:actions>
            @if ($configured)
                <span class="hidden text-xs text-subtle sm:inline" title="Last synced">
                    <span wire:loading.remove wire:target="sync,syncIfStale">{{ $lastSync ? 'Synced ' . \Illuminate\Support\Carbon::parse($lastSync)->diffForHumans() : 'Not synced yet' }}</span>
                    <span wire:loading wire:target="sync,syncIfStale" class="inline-flex items-center gap-2"><span class="spinner spinner-sm"></span> Checking for mail…</span>
                </span>
                <button type="button" class="btn btn-secondary" wire:click="sync"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i> Refresh</button>
            @endif
            <a href="{{ route('admin.compose') }}" wire:navigate class="btn btn-primary"><i class="bi bi-pencil-square" aria-hidden="true"></i> Compose</a>
        </x-slot:actions>
    </x-admin.page-header>

    @if (! $configured)
        <section class="card">
            <x-admin.empty icon="bi-envelope-at" title="Connect your mailbox" text="Add your Hostinger mailbox details to the server's .env file, then reload this page. The password stays on the server and is never stored in the code.">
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
                <i class="bi bi-exclamation-triangle mt-0.5" aria-hidden="true"></i>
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
                                <i class="bi {{ $icon }} mr-1.5" aria-hidden="true"></i>{{ $label }}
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
                        @forelse ($messages as $item)
                            @php $isSent = $folder === 'sent'; @endphp
                            <button type="button" wire:key="m-{{ $item->id }}" wire:click="open({{ $item->id }})"
                                @class(['flex w-full gap-3 border-b border-line px-4 py-3.5 text-left transition-colors hover:bg-surface/70', 'bg-accent-soft/50' => $message?->id === $item->id])>
                                <span @class(['mt-1.5 size-2 shrink-0 rounded-full', 'bg-accent' => ! $item->seen && ! $isSent, 'bg-transparent' => $item->seen || $isSent]) aria-hidden="true"></span>
                                <span class="min-w-0 flex-1">
                                    <span class="flex items-baseline justify-between gap-2">
                                        <span @class(['truncate text-sm text-fg', 'font-semibold' => ! $item->seen && ! $isSent, 'font-medium' => $item->seen || $isSent])>
                                            {{ $isSent ? 'To: ' . $item->recipient : $item->sender }}
                                        </span>
                                        <span class="shrink-0 text-xs text-subtle" title="{{ $item->sent_at?->format('j M Y, g:i A') }}">
                                            {{ $item->sent_at?->isToday() ? $item->sent_at->format('g:i A') : $item->sent_at?->format($item->sent_at?->isCurrentYear() ? 'j M' : 'j M Y') }}
                                        </span>
                                    </span>
                                    <span @class(['mt-0.5 flex items-center gap-1.5 truncate text-sm', 'font-medium text-fg' => ! $item->seen && ! $isSent, 'text-muted' => $item->seen || $isSent])>
                                        @if ($item->answered)<i class="bi bi-reply-fill text-xs text-subtle" title="Replied" aria-label="Replied"></i>@endif
                                        <span class="truncate">{{ $item->subject ?: '(no subject)' }}</span>
                                    </span>
                                    <span class="mt-0.5 flex items-center gap-1.5 text-xs text-subtle">
                                        @if ($item->attachments)<i class="bi bi-paperclip" aria-label="Has attachments"></i>@endif
                                        <span class="truncate">{{ $item->snippet }}</span>
                                    </span>
                                </span>
                            </button>
                        @empty
                            <x-admin.empty :icon="$current ? 'bi-inbox' : 'bi-arrow-repeat'"
                                :title="! $current ? 'Fetching your mailbox…' : ($search || $unreadOnly ? 'No messages match' : 'This folder is empty')"
                                :text="! $current ? 'The first sync can take up to a minute.' : null" />
                        @endforelse
                        @if ($messages->hasPages())
                            {{ $messages->onEachSide(0)->links('components.admin.pagination') }}
                        @endif
                    </div>
                </div>

                {{-- Reader --}}
                <div @class(['inbox-reader min-w-0', 'hidden lg:block' => ! $message])>
                    @if ($message)
                        <article wire:key="reader-{{ $message->id }}">
                            <div class="flex items-start gap-3 border-b border-line px-5 py-4">
                                <button type="button" class="icon-btn -ml-2 lg:hidden" wire:click="back" aria-label="Back to list"><i class="bi bi-arrow-left" aria-hidden="true"></i></button>
                                <div class="min-w-0 flex-1">
                                    <h2 class="text-lg font-semibold leading-snug text-fg" style="text-wrap: balance">{{ $message->subject ?: '(no subject)' }}</h2>
                                    <div class="mt-3 flex items-start gap-3">
                                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-accent-soft font-semibold uppercase text-accent">{{ mb_substr($message->sender, 0, 1) }}</span>
                                        <div class="min-w-0 text-sm">
                                            <p class="truncate"><span class="font-medium text-fg">{{ $message->from_name ?: $message->from_email }}</span>
                                                @if ($message->from_name)<span class="text-subtle">&lt;{{ $message->from_email }}&gt;</span>@endif</p>
                                            <p class="truncate text-xs text-muted">To: {{ collect($message->to)->map(fn ($a) => $a['name'] ?: $a['email'])->implode(', ') ?: '—' }}</p>
                                            @if ($message->cc)<p class="truncate text-xs text-muted">CC: {{ collect($message->cc)->map(fn ($a) => $a['name'] ?: $a['email'])->implode(', ') }}</p>@endif
                                        </div>
                                    </div>
                                </div>
                                <div class="flex shrink-0 flex-col items-end gap-2">
                                    <span class="text-xs text-subtle" title="{{ $message->sent_at?->format('l j F Y, g:i A') }}">{{ $message->sent_at?->format('j M Y, g:i A') }}</span>
                                    <div class="flex items-center gap-1">
                                        <button type="button" class="icon-btn hidden lg:inline-flex" data-inbox-wide-toggle title="Widescreen" aria-label="Toggle widescreen reading">
                                            <i class="bi bi-arrows-angle-expand inbox-wide-off" aria-hidden="true"></i>
                                            <i class="bi bi-arrows-angle-contract inbox-wide-on" aria-hidden="true"></i>
                                        </button>
                                        <button type="button" class="icon-btn" wire:click="reply" title="Reply"><i class="bi bi-reply" aria-hidden="true"></i></button>
                                        <button type="button" class="icon-btn" wire:click="reply(true)" title="Reply all"><i class="bi bi-reply-all" aria-hidden="true"></i></button>
                                        <button type="button" class="icon-btn" wire:click="toggleSeen({{ $message->id }})" title="Mark as unread"><i class="bi bi-envelope" aria-hidden="true"></i></button>
                                    </div>
                                </div>
                            </div>

                            @if ($message->attachments)
                                <div class="flex flex-wrap gap-2 border-b border-line px-5 py-3">
                                    @foreach ($message->attachments as $file)
                                        <a href="{{ route('admin.inbox.attachment', [$message, $file['index']]) }}" class="inline-flex max-w-xs items-center gap-2 rounded-lg border border-line bg-surface px-3 py-2 text-xs transition-colors hover:border-line-strong">
                                            <i class="bi bi-file-earmark-arrow-down text-accent" aria-hidden="true"></i>
                                            <span class="truncate font-medium text-fg">{{ $file['name'] }}</span>
                                            <span class="shrink-0 text-subtle">{{ ($file['size'] ?? 0) >= 1048576 ? number_format($file['size'] / 1048576, 1) . ' MB' : max(1, round(($file['size'] ?? 0) / 1024)) . ' KB' }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            {{-- Body: sandboxed (no scripts), links open in a new tab --}}
                            <div wire:ignore wire:key="body-{{ $message->id }}" class="bg-white"
                                x-data="{
                                    images: true,
                                    html: @js(\App\Services\Inbox::displayHtml($message)),
                                    doc() {
                                        const img = this.images ? '* data: blob:' : 'data:';
                                        return `<!doctype html><html><head><meta charset='utf-8'><meta http-equiv='Content-Security-Policy' content=&quot;default-src 'none'; img-src ${img}; style-src 'unsafe-inline' https: http:; font-src https: data:; media-src https:&quot;><base target='_blank'><style>html,body{margin:0}body{padding:20px 22px;font:14px/1.6 -apple-system,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1f2430;background:#fff;word-wrap:break-word;overflow-wrap:anywhere}img{max-width:100%;height:auto}table{max-width:100%}blockquote{margin:0 0 0 .5em;padding-left:1em;border-left:3px solid #d6dae3;color:#5a6170}</style></head><body>${this.html}</body></html>`;
                                    },
                                    fit() {
                                        try { this.$refs.frame.style.height = (this.$refs.frame.contentDocument.documentElement.scrollHeight + 4) + 'px'; } catch (e) {}
                                    },
                                }">
                                <div class="flex items-center justify-end gap-2 border-b border-line bg-surface px-5 py-1.5 text-xs text-muted">
                                    <button type="button" class="hover:text-fg" x-on:click="images = !images" x-text="images ? 'Hide images' : 'Show images'"></button>
                                </div>
                                <iframe x-ref="frame" :srcdoc="doc()" x-on:load="fit(); setTimeout(() => fit(), 400)" title="Message"
                                    sandbox="allow-same-origin allow-popups allow-popups-to-escape-sandbox" referrerpolicy="no-referrer"
                                    class="block min-h-64 w-full border-0"></iframe>
                            </div>

                            {{-- Reply --}}
                            <div class="border-t border-line p-5">
                                @if ($replying)
                                    <form wire:submit="sendReply" class="space-y-4" novalidate>
                                        <div class="flex items-center justify-between">
                                            <h3 class="text-sm font-semibold text-fg"><i class="bi bi-reply mr-1.5 text-accent" aria-hidden="true"></i>Reply</h3>
                                            <button type="button" class="icon-btn" wire:click="closeReply" aria-label="Discard reply"><i class="bi bi-x-lg" aria-hidden="true"></i></button>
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
                                            <x-admin.editor wire:model="body" uploads placeholder="Write your reply…" />
                                            @error('body') <span class="field-error">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                            <label class="toggle text-sm"><input type="checkbox" wire:model="quote"><span></span> Include the original message</label>
                                            <div class="flex gap-2">
                                                <button type="button" class="btn btn-secondary" wire:click="closeReply">Discard</button>
                                                <button type="submit" class="btn btn-primary"><i class="bi bi-send" aria-hidden="true"></i> Send reply</button>
                                            </div>
                                        </div>
                                    </form>
                                @else
                                    <div class="flex flex-wrap gap-2">
                                        <button type="button" class="btn btn-secondary" wire:click="reply"><i class="bi bi-reply" aria-hidden="true"></i> Reply</button>
                                        @if (count($message->to ?? []) + count($message->cc ?? []) > 1)
                                            <button type="button" class="btn btn-secondary" wire:click="reply(true)"><i class="bi bi-reply-all" aria-hidden="true"></i> Reply all</button>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </article>
                    @else
                        <x-admin.empty icon="bi-envelope-open" title="Select a message" text="Choose a message from the list to read and reply." class="h-full" />
                    @endif
                </div>
            </div>
        </section>
    @endif
</div>
