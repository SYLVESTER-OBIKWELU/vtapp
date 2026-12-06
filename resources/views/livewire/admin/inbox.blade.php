<div wire:init="syncIfStale" @if ($configured && $syncing) wire:poll.3s="checkSync" @elseif ($configured) wire:poll.60s.visible="refreshList" @endif>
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

            <div class="inbox-grid grid min-h-[32rem]" x-data="inboxList(@js($openId))">
                {{-- Message list --}}
                <div class="inbox-list border-line lg:border-r">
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
                            <div wire:key="t-{{ $item->id }}" data-row="{{ $item->id }}" class="group relative flex w-full gap-3 border-b border-line px-4 py-3.5 transition-colors hover:bg-surface/70">
                                @if ($isDraft)
                                    <a href="{{ route('admin.compose', ['draft' => $item->id]) }}" wire:navigate class="absolute inset-0" aria-label="Open draft {{ $item->subject }}"></a>
                                @else
                                    <button type="button" x-on:click="open({{ $item->id }}, $el)" class="absolute inset-0" aria-label="Open conversation {{ $item->subject }}"></button>
                                @endif
                                <span @class(['mt-1.5 size-2 shrink-0 rounded-full', 'bg-accent' => $unread, 'bg-transparent' => ! $unread]) data-unread-dot aria-hidden="true"></span>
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

                {{-- Reader (separate component) --}}
                <div class="inbox-reader min-w-0">
                    <livewire:admin.inbox-reader :folder="$folder" :open-id="$openId" :key="'inbox-reader-' . $folder" />
                </div>
            </div>
        </section>
    @endif
</div>
