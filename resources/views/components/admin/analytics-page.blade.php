{{-- Shared analytics body for Site visitors and Portfolio views (see App\Livewire\Concerns\VisitAnalytics). --}}
@props([
    'rows', 'stats', 'chart', 'chartMax', 'countries', 'devices', 'breakdownTotal',
    'range' => '', 'search' => '', 'noun' => 'visit', 'emptyText' => null,
])

@php
    use App\Support\VisitFormat;
    $plural = \Illuminate\Support\Str::plural($noun);
    $rangeLabel = ['' => 'All time', 'today' => 'Today', '7d' => 'Last 7 days', '30d' => 'Last 30 days'][$range] ?? 'All time';
@endphp

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <x-admin.stat label="Today" :value="(int) $stats->today" icon="icon-eye" hint="Since midnight" />
    <x-admin.stat label="Last 7 days" :value="(int) $stats->week" icon="icon-calendar-week" tone="sky" hint="Including today" />
    <x-admin.stat label="This month" :value="(int) $stats->month" icon="icon-graph-up-arrow" tone="violet" :hint="now()->format('F Y')" />
    <x-admin.stat label="All time" :value="(int) $stats->total" icon="icon-globe2" tone="green" :hint="number_format((int) $stats->unique_ips) . ' unique IP addresses'" />
</div>

<div class="mt-4 grid gap-4 lg:grid-cols-3">
    <section class="card p-5 lg:col-span-2" aria-labelledby="chart-title">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 id="chart-title" class="text-sm font-semibold text-fg">Daily {{ $plural }}</h2>
                <p class="text-xs text-subtle">Last 30 days</p>
            </div>
            <span class="badge badge-neutral tabular-nums">{{ number_format($chart->sum('visits')) }} total</span>
        </div>
        <div class="mt-6 flex h-44 items-end gap-[3px] sm:gap-1" role="img" aria-label="Daily {{ $plural }} for the last 30 days">
            @foreach ($chart as $day)
                @php $h = max(2, round($day['visits'] / $chartMax * 100)); @endphp
                <div class="group relative flex h-full flex-1 flex-col justify-end">
                    <div @class(['pointer-events-none absolute bottom-full z-10 mb-2 hidden whitespace-nowrap rounded-md bg-ink px-2 py-1 text-xs text-white group-hover:block', 'left-0' => $loop->index < 3, 'right-0' => $loop->remaining < 3, 'left-1/2 -translate-x-1/2' => $loop->index >= 3 && $loop->remaining >= 3])>
                        {{ $day['date']->format('D j M') }} · {{ number_format($day['visits']) }}
                    </div>
                    <div @class(['w-full rounded-t transition-colors', 'bg-accent' => $loop->last, 'bg-accent/35 group-hover:bg-accent/60' => ! $loop->last]) style="height: {{ $h }}%"></div>
                </div>
            @endforeach
        </div>
        <div class="mt-2 flex justify-between text-[0.6875rem] text-subtle">
            <span>{{ $chart->first()['date']->format('j M') }}</span>
            <span>Today</span>
        </div>
    </section>

    <section class="card p-5" aria-label="Breakdown">
        <p class="text-xs text-subtle">{{ $rangeLabel }}</p>
        @foreach (['Top countries' => [$countries, 'icon-geo-alt'], 'Devices' => [$devices, 'icon-laptop']] as $heading => [$items, $icon])
            <h2 @class(['text-sm font-semibold text-fg', 'mt-1' => $loop->first, 'mt-6' => ! $loop->first])>{{ $heading }}</h2>
            @forelse ($items as $item)
                @php $pct = round($item['visits'] / $breakdownTotal * 100); @endphp
                <div class="mt-3">
                    <div class="flex items-center justify-between gap-3 text-sm">
                        <span class="flex min-w-0 items-center gap-2 text-fg"><i class="icon {{ $icon }} text-subtle" aria-hidden="true"></i><span class="truncate">{{ $item['label'] }}</span></span>
                        <span class="shrink-0 tabular-nums text-muted">{{ number_format($item['visits']) }} <span class="text-xs text-subtle">· {{ $pct }}%</span></span>
                    </div>
                    <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-surface">
                        <div class="h-full rounded-full bg-accent" style="width: {{ max(2, $pct) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="mt-3 text-sm text-subtle">No data for this period.</p>
            @endforelse
        @endforeach
    </section>
</div>

<section class="card mt-4">
    <div class="flex flex-col gap-3 border-b border-line p-4 lg:flex-row lg:items-center lg:justify-between sm:px-5">
        <div class="seg" role="group" aria-label="Date range">
            @foreach (['' => 'All', 'today' => 'Today', '7d' => '7 days', '30d' => '30 days'] as $value => $label)
                <button type="button" wire:click="$set('range', '{{ $value }}')" aria-pressed="{{ $range === $value ? 'true' : 'false' }}">{{ $label }}</button>
            @endforeach
        </div>
        <div class="flex items-center gap-3">
            <x-admin.search wire:model.live.debounce.300ms="search" placeholder="Search IP, location or device" />
            <x-admin.per-page wire:model.live="perPage" />
        </div>
    </div>

    <div wire:loading.delay.class="opacity-60" class="transition-opacity">
        @if ($rows->count())
            <div class="table-wrap">
                <table class="adm-table">
                    <thead><tr><th>IP address</th><th>Location</th><th>Device</th><th>Browser</th><th>When</th></tr></thead>
                    <tbody>
                        @foreach ($rows as $row)
                            @php
                                $location = VisitFormat::plainValue($row->getRawOriginal('location'));
                                [$type, $os, $browser, $deviceIcon] = VisitFormat::deviceParts($row->getRawOriginal('device'));
                            @endphp
                            <tr wire:key="row-{{ $row->id }}">
                                <td class="whitespace-nowrap font-mono text-xs text-fg">{{ $row->ip_address ?: '—' }}</td>
                                <td class="max-w-[16rem]">
                                    <span class="flex items-center gap-2">
                                        <i class="icon {{ in_array($location, ['', 'Unknown'], true) ? 'icon-question-circle' : ($location === 'Local Network' ? 'icon-house' : 'icon-geo-alt') }} text-subtle" aria-hidden="true"></i>
                                        <span class="truncate text-fg" title="{{ $location }}">{{ $location ?: 'Unknown' }}</span>
                                    </span>
                                </td>
                                <td>
                                    <span class="flex items-center gap-2 whitespace-nowrap">
                                        <i class="icon {{ $deviceIcon }} text-subtle" aria-hidden="true"></i>
                                        <span class="text-fg">{{ $type }}</span>
                                        @if ($os)<span class="text-xs text-subtle">{{ $os }}</span>@endif
                                    </span>
                                </td>
                                <td class="whitespace-nowrap">{{ $browser ?: '—' }}</td>
                                <td class="whitespace-nowrap text-xs" title="{{ $row->updated_at?->format('j M Y, g:i A') }}">
                                    {{ $row->created_at?->diffForHumans() }}
                                    @if ($row->updated_at && $row->created_at && $row->updated_at->gt($row->created_at->copy()->addMinute()))
                                        <span class="block text-subtle">last seen {{ $row->updated_at->diffForHumans() }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $rows->links('components.admin.pagination') }}
        @else
            <x-admin.empty icon="icon-graph-up" :title="$search || $range ? 'No ' . $plural . ' match these filters' : 'No ' . $plural . ' recorded yet'" :text="$search || $range ? 'Try a wider date range or a different search.' : $emptyText" />
        @endif
    </div>
</section>
