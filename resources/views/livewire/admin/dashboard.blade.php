<div>
    <x-admin.page-header title="Welcome back, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') }}" subtitle="Here is what is happening across your website today.">
        <x-slot:actions>
            <a href="{{ route('admin.projects.create') }}" wire:navigate class="btn btn-secondary"><i class="icon icon-plus-lg" aria-hidden="true"></i> New project</a>
            <a href="{{ route('admin.compose') }}" wire:navigate class="btn btn-primary"><i class="icon icon-pencil-square" aria-hidden="true"></i> Compose email</a>
        </x-slot:actions>
    </x-admin.page-header>

    {{-- Traffic --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat label="Visits today" :value="(int) $visits->today" icon="icon-eye" :href="route('visitors')" hint="Site visits since midnight" />
        <x-admin.stat label="This week" :value="(int) $visits->week" icon="icon-calendar-week" tone="sky" :href="route('visitors')" hint="Since Monday" />
        <x-admin.stat label="This month" :value="(int) $visits->month" icon="icon-graph-up-arrow" tone="violet" :href="route('visitors')">
            <x-slot:footer>
                @if (! is_null($monthChange))
                    <span @class(['font-medium', 'text-emerald-600 dark:text-emerald-400' => $monthChange >= 0, 'text-red-600 dark:text-red-400' => $monthChange < 0])>
                        {{ $monthChange >= 0 ? '+' : '' }}{{ $monthChange }}%
                    </span> daily average vs last month ({{ number_format((int) $visits->last_month) }})
                @else
                    Last month: {{ number_format((int) $visits->last_month) }}
                @endif
            </x-slot:footer>
        </x-admin.stat>
        <x-admin.stat label="All-time visits" :value="(int) $visits->total" icon="icon-globe2" tone="green" :href="route('visitors')" hint="Since tracking began" />
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        {{-- Visits chart --}}
        <section class="card p-5 lg:col-span-2" aria-labelledby="traffic-title">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 id="traffic-title" class="text-sm font-semibold text-fg">Site visits</h2>
                    <p class="text-xs text-subtle">Last 14 days</p>
                </div>
                <span class="badge badge-neutral tabular-nums">{{ number_format($chart->sum('visits')) }} total</span>
            </div>
            <div class="mt-6 flex h-48 items-end gap-1.5 sm:gap-2" role="img" aria-label="Daily site visits for the last 14 days">
                @foreach ($chart as $day)
                    @php $h = max(2, round($day['visits'] / $chartMax * 100)); @endphp
                    <div class="group relative flex h-full flex-1 flex-col justify-end">
                        <div @class(['pointer-events-none absolute bottom-full z-10 mb-2 hidden whitespace-nowrap rounded-md bg-ink px-2 py-1 text-xs text-white group-hover:block', 'left-0' => $loop->index < 3, 'right-0' => $loop->remaining < 3, 'left-1/2 -translate-x-1/2' => $loop->index >= 3 && $loop->remaining >= 3])>
                            {{ $day['date']->format('D j M') }} · {{ number_format($day['visits']) }}
                        </div>
                        <div @class(['w-full rounded-t-md transition-colors', 'bg-accent' => $loop->last, 'bg-accent/35 group-hover:bg-accent/60' => ! $loop->last]) style="height: {{ $h }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex justify-between text-[0.6875rem] text-subtle">
                <span>{{ $chart->first()['date']->format('j M') }}</span>
                <span>Today</span>
            </div>
        </section>

        {{-- Totals --}}
        <section class="card divide-y divide-line" aria-label="Totals">
            @foreach ([
                ['Unread messages', (int) $messages->unread, 'icon-chat-square-dots', route('messages'), (int) $messages->total . ' total'],
                ['Portfolio views', (int) $portfolio->total, 'icon-person-badge', route('view_portfolio'), number_format((int) $portfolio->month) . ' this month'],
                ['Subscribers', $counts['subscribers'], 'icon-envelope-paper', route('newsletter'), 'Newsletter list'],
                ['Replies sent', $counts['responses'], 'icon-reply', route('responses'), 'To enquiries'],
                ['Active projects', $counts['projects'], 'icon-kanban', route('admin.projects.index'), 'Published'],
                ['Active reviews', $counts['reviews'], 'icon-star', route('admin.reviews.index'), 'Published'],
            ] as [$label, $value, $icon, $href, $hint])
                <a href="{{ $href }}" wire:navigate class="flex items-center gap-3 px-5 py-3.5 transition-colors hover:bg-surface/70 first:rounded-t-xl last:rounded-b-xl">
                    <span class="icon-tile size-9 text-base"><i class="icon {{ $icon }}" aria-hidden="true"></i></span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-sm font-medium text-fg">{{ $label }}</span>
                        <span class="block text-xs text-subtle">{{ $hint }}</span>
                    </span>
                    <span class="text-lg font-semibold tabular-nums text-fg">{{ number_format($value) }}</span>
                </a>
            @endforeach
        </section>
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        {{-- Recent messages --}}
        <section class="card" aria-labelledby="recent-messages">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 id="recent-messages" class="text-sm font-semibold text-fg">Latest enquiries</h2>
                <a href="{{ route('messages') }}" wire:navigate class="link">View all <i class="icon icon-arrow-right" aria-hidden="true"></i></a>
            </div>
            @forelse ($recentMessages as $message)
                <a href="{{ route('messages') }}" wire:navigate class="flex items-center gap-3 border-b border-line px-5 py-3.5 transition-colors last:border-0 hover:bg-surface/70">
                    <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-accent-soft text-sm font-semibold text-accent">{{ strtoupper(mb_substr($message->name ?: '?', 0, 1)) }}</span>
                    <span class="min-w-0 flex-1">
                        <span class="flex items-center gap-2">
                            <span class="truncate text-sm font-medium text-fg">{{ $message->name }}</span>
                            @if ($message->status === 'new')<span class="badge badge-accent badge-dot">New</span>@endif
                        </span>
                        <span class="block truncate text-xs text-muted">{{ $message->subject }}</span>
                    </span>
                    <span class="shrink-0 text-xs text-subtle">{{ $message->created_at?->diffForHumans(short: true) }}</span>
                </a>
            @empty
                <x-admin.empty icon="icon-chat-square-text" title="No enquiries yet" />
            @endforelse
        </section>

        {{-- Recent emails --}}
        <section class="card" aria-labelledby="recent-emails">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 id="recent-emails" class="text-sm font-semibold text-fg">Recently sent</h2>
                <a href="{{ route('admin.compose') }}" wire:navigate class="link">Compose <i class="icon icon-arrow-right" aria-hidden="true"></i></a>
            </div>
            @forelse ($recentEmails as $email)
                <div class="flex items-center gap-3 border-b border-line px-5 py-3.5 last:border-0">
                    <span class="icon-tile size-9 text-base"><i class="icon {{ ['reply' => 'icon-reply', 'newsletter' => 'icon-envelope-paper'][$email->type] ?? 'icon-send' }}" aria-hidden="true"></i></span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-medium text-fg">{{ $email->subject }}</span>
                        <span class="block text-xs text-muted">{{ ucfirst($email->type) }} · {{ $email->recipient_count }} {{ \Illuminate\Support\Str::plural('recipient', $email->recipient_count) }}</span>
                    </span>
                    @include('livewire.admin.partials.email-status', ['status' => $email->status])
                </div>
            @empty
                <x-admin.empty icon="icon-send" title="No emails sent from the panel yet" text="Replies, newsletters and composed emails will appear here." />
            @endforelse
        </section>
    </div>
</div>
