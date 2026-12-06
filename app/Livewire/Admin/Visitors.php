<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\VisitAnalytics;
use App\Models\Visitor;
use Livewire\Component;

class Visitors extends Component
{
    use VisitAnalytics;

    protected function analyticsModel(): string
    {
        return Visitor::class;
    }

    public function render()
    {
        return view('livewire.admin.visitors', $this->analyticsData());
    }
}
