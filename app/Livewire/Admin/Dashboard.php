<?php

namespace App\Livewire\Admin;

use App\Models\Contact;
use App\Models\NewsLetter;
use App\Models\Portfolio;
use App\Models\Project;
use App\Models\Response;
use App\Models\Review;
use App\Models\SentEmail;
use App\Models\Visitor;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $now = now();

        // One pass over each table with conditional sums instead of loading every row.
        $visits = Visitor::query()->selectRaw(
            'COUNT(*) as total,
             SUM(created_at >= ?) as today,
             SUM(created_at >= ?) as week,
             SUM(created_at >= ?) as month,
             SUM(created_at >= ? AND created_at < ?) as last_month',
            [$now->copy()->startOfDay(), $now->copy()->startOfWeek(), $now->copy()->startOfMonth(),
                $now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->startOfMonth()]
        )->first();

        $portfolio = Portfolio::query()->selectRaw(
            'COUNT(*) as total, SUM(created_at >= ?) as month',
            [$now->copy()->startOfMonth()]
        )->first();

        $messages = Contact::query()->selectRaw("COUNT(*) as total, SUM(status = 'new') as unread")->first();

        // Daily site visits for the last 14 days.
        $from = $now->copy()->subDays(13)->startOfDay();
        $daily = Visitor::query()
            ->where('created_at', '>=', $from)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->selectRaw('DATE(created_at) as day, COUNT(*) as visits')
            ->pluck('visits', 'day');
        $chart = collect(CarbonPeriod::create($from, $now->copy()->startOfDay()))
            ->map(fn ($date) => ['date' => $date, 'visits' => (int) ($daily[$date->toDateString()] ?? 0)]);

        $monthChange = $visits->last_month > 0
            ? round((($visits->month / max($now->day, 1)) / ($visits->last_month / $now->copy()->subMonthNoOverflow()->daysInMonth) - 1) * 100)
            : null;

        return view('livewire.admin.dashboard', [
            'visits' => $visits,
            'monthChange' => $monthChange,
            'portfolio' => $portfolio,
            'messages' => $messages,
            'counts' => [
                'subscribers' => NewsLetter::count(),
                'responses' => Response::count(),
                'projects' => Project::where('is_active', true)->count(),
                'reviews' => Review::where('is_active', true)->count(),
            ],
            'chart' => $chart,
            'chartMax' => max(1, $chart->max('visits')),
            'recentMessages' => Contact::latest()->limit(5)->get(['id', 'name', 'email', 'subject', 'status', 'created_at']),
            'recentEmails' => SentEmail::latest()->limit(5)->get(['id', 'type', 'subject', 'recipient_count', 'status', 'created_at']),
        ]);
    }
}
