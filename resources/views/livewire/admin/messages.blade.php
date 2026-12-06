<div>
    <x-admin.page-header title="Messages" subtitle="Enquiries sent through the website and portfolio contact forms.">
        <x-slot:actions>
            <a href="{{ route('admin.compose') }}" wire:navigate class="btn btn-primary"><i class="icon icon-pencil-square" aria-hidden="true"></i> Compose</a>
        </x-slot:actions>
    </x-admin.page-header>

    <section class="card">
        <div class="flex flex-col gap-3 border-b border-line p-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <div class="seg" role="group" aria-label="Filter by status">
                @foreach (['' => ['All', $counts->total], 'new' => ['Unread', $counts->unread], 'read' => ['Read', null], 'replied' => ['Replied', $counts->replied]] as $value => [$label, $n])
                    <button type="button" wire:click="$set('status', '{{ $value }}')" aria-pressed="{{ $status === $value ? 'true' : 'false' }}">
                        {{ $label }}@if (! is_null($n)) <span class="ml-1 text-xs tabular-nums text-subtle">{{ (int) $n }}</span>@endif
                    </button>
                @endforeach
            </div>
            <div class="flex items-center gap-3">
                <x-admin.search wire:model.live.debounce.300ms="search" placeholder="Search name, email or subject" />
                <x-admin.per-page wire:model.live="perPage" />
            </div>
        </div>

        <div class="relative">
            <div wire:loading.delay.class="opacity-60" class="transition-opacity">
                @if ($messages->count())
                    <div class="table-wrap">
                        <table class="adm-table">
                            <thead>
                                <tr><th>From</th><th>Subject</th><th>Status</th><th>Received</th><th class="text-right">Actions</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($messages as $message)
                                    <tr wire:key="msg-{{ $message->id }}" class="cursor-pointer" wire:click="openMessage({{ $message->id }})">
                                        <td>
                                            <div class="flex items-center gap-3">
                                                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-accent-soft text-sm font-semibold text-accent">{{ strtoupper(mb_substr($message->name ?: '?', 0, 1)) }}</span>
                                                <div class="min-w-0">
                                                    <p @class(['truncate text-fg', 'font-semibold' => $message->status === 'new', 'font-medium' => $message->status !== 'new'])>{{ $message->name }}</p>
                                                    <p class="truncate text-xs text-subtle">{{ $message->email }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="max-w-sm">
                                            <p @class(['truncate', 'font-semibold text-fg' => $message->status === 'new', 'text-fg' => $message->status !== 'new'])>{{ $message->subject }}</p>
                                            <p class="truncate text-xs text-subtle">{{ \Illuminate\Support\Str::limit($message->body, 90) }}</p>
                                        </td>
                                        <td>
                                            @if ($message->status === 'new')
                                                <span class="badge badge-accent badge-dot">Unread</span>
                                            @elseif ($message->status === 'replied' || $message->responses_count)
                                                <span class="badge badge-green badge-dot">Replied</span>
                                            @else
                                                <span class="badge badge-neutral badge-dot">Read</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap text-xs" title="{{ $message->created_at?->format('j M Y, g:i A') }}">{{ $message->created_at?->diffForHumans() }}</td>
                                        <td class="whitespace-nowrap text-right" x-on:click.stop>
                                            <button type="button" class="icon-btn" wire:click="openMessage({{ $message->id }})" title="Open"><i class="icon icon-envelope-open" aria-hidden="true"></i></button>
                                            <button type="button" class="icon-btn" wire:click="openReply({{ $message->id }})" title="Reply"><i class="icon icon-reply" aria-hidden="true"></i></button>
                                            <button type="button" class="icon-btn icon-btn-danger" wire:click="deleteMessage({{ $message->id }})" wire:confirm="Delete this message from {{ $message->name }}? This cannot be undone." title="Delete"><i class="icon icon-trash3" aria-hidden="true"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $messages->links('components.admin.pagination') }}
                @else
                    <x-admin.empty icon="icon-chat-square-text" :title="$search || $status ? 'No messages match your filters' : 'No messages yet'" :text="$search || $status ? 'Try a different search or status.' : 'Enquiries from your contact forms will appear here.'" />
                @endif
            </div>
        </div>
    </section>

    {{-- Read message --}}
    <x-admin.modal :show="(bool) $open" close="closeMessage" :title="$open?->subject" :subtitle="$open ? 'From ' . $open->name . ' · ' . $open->created_at?->format('j M Y, g:i A') : null">
        @if ($open)
            <div class="flex items-center gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-accent-soft font-semibold text-accent">{{ strtoupper(mb_substr($open->name ?: '?', 0, 1)) }}</span>
                <div class="min-w-0">
                    <p class="font-medium text-fg">{{ $open->name }}</p>
                    <a href="mailto:{{ $open->email }}" class="text-sm text-accent hover:underline">{{ $open->email }}</a>
                </div>
                @if ($open->ip)<span class="badge badge-neutral ml-auto font-mono">{{ $open->ip }}</span>@endif
            </div>
            <div class="mt-5 whitespace-pre-line rounded-lg border border-line bg-surface/60 p-4 text-sm leading-relaxed text-fg">{{ $open->body }}</div>

            @if ($open->responses->count())
                <p class="mt-6 text-xs font-medium uppercase tracking-[0.1em] text-subtle">Your replies</p>
                <div class="mt-2 space-y-3">
                    @foreach ($open->responses as $response)
                        <div class="rounded-lg border border-line p-4">
                            <p class="text-xs text-subtle">{{ $response->created_at?->format('j M Y, g:i A') }}</p>
                            <div class="prose-mail mt-2 text-sm leading-relaxed text-muted">{!! \App\Support\EmailHtml::isHtml($response->body) ? \App\Support\EmailHtml::clean($response->body) : nl2br(e($response->body)) !!}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
        <x-slot:footer>
            @if ($open)
                <button type="button" class="btn btn-ghost mr-auto" wire:click="markUnread({{ $open->id }})"><i class="icon icon-envelope" aria-hidden="true"></i> Mark unread</button>
                <button type="button" class="btn btn-secondary" wire:click="closeMessage">Close</button>
                <button type="button" class="btn btn-primary" wire:click="openReply({{ $open->id }})"><i class="icon icon-reply" aria-hidden="true"></i> Reply</button>
            @endif
        </x-slot:footer>
    </x-admin.modal>

    {{-- Reply --}}
    <x-admin.modal :show="(bool) $replyTo" close="closeReply" title="Reply" :subtitle="$replyTo ? 'To ' . $replyTo->name . ' <' . $replyTo->email . '>' : null" width="max-w-3xl">
        @if ($replyTo)
            <form id="reply-form" wire:submit="sendReply" class="space-y-4" novalidate>
                <details class="rounded-lg border border-line bg-surface/60">
                    <summary class="cursor-pointer px-4 py-2.5 text-sm text-muted">Original message: <span class="font-medium text-fg">{{ $replyTo->subject }}</span></summary>
                    <div class="whitespace-pre-line border-t border-line px-4 py-3 text-sm text-muted">{{ $replyTo->body }}</div>
                </details>
                <div>
                    <label class="field-label" for="replySubject">Subject</label>
                    <input id="replySubject" type="text" wire:model="replySubject" class="field">
                    @error('replySubject') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <span class="field-label">Message</span>
                    <x-admin.editor wire:model="replyBody" uploads placeholder="Write your reply…" />
                    @error('replyBody') <span class="field-error">{{ $message }}</span> @enderror
                    <span class="field-hint">Sent with "Hello {{ \Illuminate\Support\Str::of($replyTo->name)->before(' ')->ucfirst() }}," and the VTAPP email design.</span>
                </div>
            </form>
        @endif
        <x-slot:footer>
            <button type="button" class="btn btn-secondary" wire:click="closeReply">Cancel</button>
            <button type="submit" form="reply-form" class="btn btn-primary" wire:loading.attr="disabled" wire:target="sendReply">
                <i class="icon icon-send" aria-hidden="true"></i> Send reply
            </button>
        </x-slot:footer>
    </x-admin.modal>
</div>
