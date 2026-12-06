<div>
    <x-admin.page-header title="Newsletter" subtitle="Manage subscribers and send branded newsletters to your list.">
        <x-slot:actions>
            <div class="seg" role="tablist" aria-label="Newsletter sections">
                <button type="button" role="tab" wire:click="$set('tab', 'subscribers')" aria-pressed="{{ $tab === 'subscribers' ? 'true' : 'false' }}"><i class="icon icon-people mr-1.5" aria-hidden="true"></i>Subscribers</button>
                <button type="button" role="tab" wire:click="$set('tab', 'write')" aria-pressed="{{ $tab === 'write' ? 'true' : 'false' }}"><i class="icon icon-pencil-square mr-1.5" aria-hidden="true"></i>Write newsletter</button>
            </div>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="mb-4 grid gap-4 sm:grid-cols-3">
        <x-admin.stat label="Subscribers" :value="$total" icon="icon-people" />
        <x-admin.stat label="New this month" :value="$thisMonth" icon="icon-person-plus" tone="green" />
        <x-admin.stat label="Last newsletter" :value="$lastIssue ? $lastIssue->created_at->format('j M') : '—'" icon="icon-envelope-paper" tone="violet"
            :hint="$lastIssue ? \Illuminate\Support\Str::limit($lastIssue->subject, 40) . ' · ' . $lastIssue->sent_count . '/' . $lastIssue->recipient_count . ' delivered' : 'Not sent yet'" />
    </div>

    @if ($tab === 'subscribers')
        <section class="card">
            <div class="flex flex-col gap-3 border-b border-line p-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <x-admin.search wire:model.live.debounce.300ms="search" placeholder="Search email" />
                <div class="flex items-center gap-3">
                    <x-admin.per-page wire:model.live="perPage" />
                    @if ($total)
                        <a href="{{ route('admin.compose', ['audience' => 'subscribers']) }}" wire:navigate class="btn btn-secondary btn-sm"><i class="icon icon-send" aria-hidden="true"></i> Email all subscribers</a>
                    @endif
                </div>
            </div>
            <div wire:loading.delay.class="opacity-60" class="transition-opacity">
                @if ($subscribers->count())
                    <div class="table-wrap">
                        <table class="adm-table">
                            <thead><tr><th>Email</th><th>Subscribed</th><th class="text-right">Actions</th></tr></thead>
                            <tbody>
                                @foreach ($subscribers as $subscriber)
                                    <tr wire:key="sub-{{ $subscriber->id }}">
                                        <td>
                                            <div class="flex items-center gap-3">
                                                <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-accent-soft text-xs font-semibold text-accent">{{ strtoupper(mb_substr($subscriber->email, 0, 1)) }}</span>
                                                <a href="mailto:{{ $subscriber->email }}" class="font-medium text-fg hover:text-accent">{{ $subscriber->email }}</a>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap text-xs" title="{{ $subscriber->created_at?->format('j M Y, g:i A') }}">{{ $subscriber->created_at?->format('j M Y') }}</td>
                                        <td class="whitespace-nowrap text-right">
                                            <a href="{{ route('admin.compose', ['to' => $subscriber->email]) }}" wire:navigate class="icon-btn" title="Email"><i class="icon icon-envelope" aria-hidden="true"></i></a>
                                            <button type="button" class="icon-btn icon-btn-danger" wire:click="deleteSubscriber({{ $subscriber->id }})" wire:confirm="Remove {{ $subscriber->email }} from the newsletter?" title="Remove"><i class="icon icon-trash3" aria-hidden="true"></i></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $subscribers->links('components.admin.pagination') }}
                @else
                    <x-admin.empty icon="icon-envelope-paper" :title="$search ? 'No subscribers match that search' : 'No subscribers yet'" :text="$search ? null : 'People who join from the website footer will appear here.'" />
                @endif
            </div>
        </section>
    @else
        <form wire:submit="sendNewsletter" class="card" novalidate>
            <div class="space-y-5 p-5 sm:p-6">
                <div class="flex items-start gap-3 rounded-lg border border-accent/20 bg-accent-soft/60 p-3.5 text-sm text-fg">
                    <i class="icon icon-info-circle mt-0.5 text-accent" aria-hidden="true"></i>
                    <p>Each of your <strong>{{ number_format($total) }}</strong> {{ \Illuminate\Support\Str::plural('subscriber', $total) }} receives a private copy with an unsubscribe link. Delivery runs in the background.</p>
                </div>
                <div>
                    <label class="field-label" for="nl-subject">Subject</label>
                    <input id="nl-subject" type="text" wire:model="subject" class="field" placeholder="e.g. What we shipped this quarter" maxlength="200">
                    @error('subject') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <span class="field-label">Banner image <span class="font-normal text-subtle">(optional)</span></span>
                    <div class="flex flex-wrap items-center gap-4">
                        @if ($image && method_exists($image, 'temporaryUrl'))
                            <img src="{{ $image->temporaryUrl() }}" alt="" class="h-20 w-36 rounded-lg border border-line object-cover">
                            <button type="button" class="btn btn-ghost btn-sm" wire:click="$set('image', null)"><i class="icon icon-x-lg" aria-hidden="true"></i> Remove</button>
                        @else
                            <label class="flex h-20 w-full cursor-pointer flex-col items-center justify-center gap-1 rounded-lg border border-dashed border-line-strong text-sm text-muted transition-colors hover:border-accent hover:text-fg sm:w-72">
                                <span wire:loading.remove wire:target="image"><i class="icon icon-image mr-1" aria-hidden="true"></i> Choose an image</span>
                                <span wire:loading wire:target="image"><i class="icon icon-arrow-repeat animate-spin mr-1" aria-hidden="true"></i> Uploading…</span>
                                <span class="text-xs text-subtle">JPG, PNG or WebP, up to 4 MB</span>
                                <input type="file" wire:model="image" accept="image/*" class="sr-only">
                            </label>
                        @endif
                    </div>
                    @error('image') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <span class="field-label">Content</span>
                    <x-admin.editor wire:model="body" uploads tall placeholder="Write your newsletter. Add headings, lists, links and images." />
                    @error('body') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="flex flex-wrap justify-end gap-2 rounded-b-xl border-t border-line bg-surface/60 px-5 py-4 sm:px-6">
                <button type="button" class="btn btn-secondary" wire:click="preview" wire:loading.attr="disabled" wire:target="preview"><i class="icon icon-eye" aria-hidden="true"></i> Preview</button>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="sendNewsletter" wire:confirm="Send this newsletter to {{ number_format($total) }} {{ \Illuminate\Support\Str::plural('subscriber', $total) }}?">
                    <i class="icon icon-send" aria-hidden="true"></i> Send to {{ number_format($total) }}
                </button>
            </div>
        </form>
    @endif

    <x-admin.modal :show="(bool) $previewHtml" close="closePreview" title="Newsletter preview" :subtitle="$subject" width="max-w-3xl">
        <iframe class="h-[70vh] w-full rounded-lg border border-line bg-white" srcdoc="{{ $previewHtml }}" title="Newsletter preview"></iframe>
        <x-slot:footer>
            <button type="button" class="btn btn-secondary" wire:click="closePreview">Keep editing</button>
        </x-slot:footer>
    </x-admin.modal>
</div>
