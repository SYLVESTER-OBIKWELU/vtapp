<div>
    <x-admin.page-header title="Responses" subtitle="Replies you have sent to website enquiries." >
        <x-slot:actions>
            <a href="{{ route('messages') }}" wire:navigate class="btn btn-secondary"><i class="icon icon-chat-square-text" aria-hidden="true"></i> Go to messages</a>
        </x-slot:actions>
    </x-admin.page-header>

    <section class="card">
        <div class="flex flex-col gap-3 border-b border-line p-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
            <x-admin.search wire:model.live.debounce.300ms="search" placeholder="Search email, name or subject" />
            <x-admin.per-page wire:model.live="perPage" />
        </div>
        <div wire:loading.delay.class="opacity-60" class="transition-opacity">
            @if ($responses->count())
                <div class="table-wrap">
                    <table class="adm-table">
                        <thead><tr><th>Recipient</th><th>Enquiry</th><th>Reply</th><th>Sent</th><th class="text-right">View</th></tr></thead>
                        <tbody>
                            @foreach ($responses as $item)
                                <tr wire:key="resp-{{ $item->id }}" class="cursor-pointer" wire:click="openResponse({{ $item->id }})">
                                    <td>
                                        <p class="font-medium text-fg">{{ $item->contact?->name ?? '—' }}</p>
                                        <p class="text-xs text-subtle">{{ $item->email }}</p>
                                    </td>
                                    <td class="max-w-[14rem]"><span class="block truncate text-fg">{{ $item->contact?->subject ?? 'Deleted message' }}</span></td>
                                    <td class="max-w-xs"><span class="block truncate">{{ \App\Support\EmailHtml::excerpt($item->body, 90) }}</span></td>
                                    <td class="whitespace-nowrap text-xs" title="{{ $item->created_at?->format('j M Y, g:i A') }}">{{ $item->created_at?->diffForHumans() }}</td>
                                    <td class="text-right"><span class="icon-btn"><i class="icon icon-chevron-right" aria-hidden="true"></i></span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $responses->links('components.admin.pagination') }}
            @else
                <x-admin.empty icon="icon-reply" :title="$search ? 'No replies match that search' : 'No replies sent yet'" :text="$search ? null : 'Reply to an enquiry from Messages and it will be logged here.'" />
            @endif
        </div>
    </section>

    <x-admin.modal :show="(bool) $response" close="closeResponse" :title="$response ? 'Reply to ' . ($response->contact?->name ?? $response->email) : null" :subtitle="$response?->created_at?->format('j M Y, g:i A')" width="max-w-3xl">
        @if ($response)
            @if ($response->contact)
                <p class="text-xs font-medium uppercase tracking-[0.1em] text-subtle">Their message · {{ $response->contact->subject }}</p>
                <div class="mt-2 whitespace-pre-line rounded-lg border border-line bg-surface/60 p-4 text-sm leading-relaxed text-muted">{{ $response->contact->body }}</div>
            @endif
            <p class="mt-5 text-xs font-medium uppercase tracking-[0.1em] text-subtle">Your reply · {{ $response->email }}</p>
            <div class="prose-mail mt-2 rounded-lg border border-line p-4 text-sm leading-relaxed text-fg">
                {!! \App\Support\EmailHtml::isHtml($response->body) ? \App\Support\EmailHtml::clean($response->body) : nl2br(e($response->body)) !!}
            </div>
        @endif
        <x-slot:footer>
            <button type="button" class="btn btn-secondary" wire:click="closeResponse">Close</button>
            @if ($response)
                <a href="{{ route('admin.compose', ['to' => $response->email]) }}" wire:navigate class="btn btn-primary"><i class="icon icon-envelope" aria-hidden="true"></i> Email again</a>
            @endif
        </x-slot:footer>
    </x-admin.modal>
</div>
