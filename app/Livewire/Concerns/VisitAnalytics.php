<?php

namespace App\Livewire\Concerns;

use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Url;
use Livewire\WithPagination;

/**
 * Shared analytics for visit tables (visitors, portfolios): ip_address, device, location, timestamps.
 * device/location are stored JSON-encoded, e.g. "Desktop-Windows 10.0-Chrome 158" and "Awka, Anambra, Nigeria".
 * Everything is aggregated in SQL; only the current page of rows is loaded.
 */
trait VisitAnalytics
{
    use WithPagination;

    #[Url(except: 10)]
    public int $perPage = 10;

    /** '' (all time) | today | 7d | 30d */
    #[Url(except: '')]
    public string $range = '';

    #[Url(except: '')]
    public string $search = '';

    /** @return class-string<Model> */
    abstract protected function analyticsModel(): string;

    public function updatingPerPage(): void
    {
        $this->resetPage();
    }

    public function updatingRange(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    protected function rangeStart(): ?\Illuminate\Support\Carbon
    {
        return match ($this->range) {
            'today' => now()->startOfDay(),
            '7d' => now()->subDays(6)->startOfDay(),
            '30d' => now()->subDays(29)->startOfDay(),
            default => null,
        };
    }

    protected function analyticsQuery(): Builder
    {
        $start = $this->rangeStart();
        $search = trim($this->search);

        return $this->analyticsModel()::query()
            ->when($start, fn ($q) => $q->where('created_at', '>=', $start))
            ->when($search !== '', fn ($q) => $q->where(function ($q) use ($search) {
                $q->where('ip_address', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('device', 'like', "%{$search}%");
            }));
    }

    protected function analyticsData(): array
    {
        $model = $this->analyticsModel();
        $now = now();

        $stats = $model::query()->selectRaw(
            'COUNT(*) as total, SUM(created_at >= ?) as today, SUM(created_at >= ?) as week, SUM(created_at >= ?) as month, COUNT(DISTINCT ip_address) as unique_ips',
            [$now->copy()->startOfDay(), $now->copy()->subDays(6)->startOfDay(), $now->copy()->startOfMonth()]
        )->first();

        $from = $now->copy()->subDays(29)->startOfDay();
        $daily = $model::query()
            ->where('created_at', '>=', $from)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->selectRaw('DATE(created_at) as day, COUNT(*) as visits')
            ->pluck('visits', 'day');
        $chart = collect(CarbonPeriod::create($from, $now->copy()->startOfDay()))
            ->map(fn ($date) => ['date' => $date, 'visits' => (int) ($daily[$date->toDateString()] ?? 0)]);

        // Breakdown for the selected range, grouped in SQL (bounded to the top 5).
        $start = $this->rangeStart();
        $scoped = fn () => $model::query()->when($start, fn ($q) => $q->where('created_at', '>=', $start));
        $clean = "TRIM(BOTH '\"' FROM %s)";

        $countries = $scoped()
            ->selectRaw('SUBSTRING_INDEX(' . sprintf($clean, 'location') . ", ', ', -1) as label, COUNT(*) as visits")
            ->groupBy('label')->orderByDesc('visits')->limit(8)->get()
            ->map(fn ($r) => ['label' => self::cleanLabel($r->label), 'visits' => (int) $r->visits]);
        $countries = self::mergeLabels($countries);

        $devices = $scoped()
            ->selectRaw('SUBSTRING_INDEX(' . sprintf($clean, 'device') . ", '-', 1) as label, COUNT(*) as visits")
            ->groupBy('label')->orderByDesc('visits')->limit(8)->get()
            ->map(fn ($r) => ['label' => self::cleanLabel($r->label === 'WebKit' ? 'Desktop' : $r->label), 'visits' => (int) $r->visits]);
        $devices = self::mergeLabels($devices);

        return [
            'rows' => $this->analyticsQuery()->latest()->paginate($this->perPage),
            'stats' => $stats,
            'chart' => $chart,
            'chartMax' => max(1, $chart->max('visits')),
            'countries' => $countries,
            'devices' => $devices,
            'breakdownTotal' => max(1, $scoped()->count()),
        ];
    }

    /** Combine rows whose labels became identical after cleaning (e.g. WebKit → Desktop); keep the top 5. */
    private static function mergeLabels(\Illuminate\Support\Collection $rows): \Illuminate\Support\Collection
    {
        return $rows->groupBy('label')
            ->map(fn ($group, $label) => ['label' => $label, 'visits' => $group->sum('visits')])
            ->sortByDesc('visits')->take(5)->values();
    }

    private static function cleanLabel(?string $label): string
    {
        $label = trim((string) $label);

        return $label === '' || $label === 'null' ? 'Unknown' : $label;
    }
}
