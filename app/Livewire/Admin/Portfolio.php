<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\VisitAnalytics;
use App\Models\Portfolio as PortfolioView;
use Livewire\Component;

class Portfolio extends Component
{
    use VisitAnalytics;

    protected function analyticsModel(): string
    {
        return PortfolioView::class;
    }

    public function render()
    {
        return view('livewire.admin.portfolio', $this->analyticsData());
    }
}
