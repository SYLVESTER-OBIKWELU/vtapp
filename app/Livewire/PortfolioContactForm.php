<?php

namespace App\Livewire;

use App\Livewire\Concerns\SubmitsEnquiry;
use App\Models\Portfolio;
use App\Services\VisitorService;
use Livewire\Component;

class PortfolioContactForm extends Component
{
    use SubmitsEnquiry;

    public function mount(): void
    {
        // A portfolio page view also counts as a site visit. Both are recorded after
        // the response, so the page never waits for the location lookup.
        VisitorService::trackLater(request());
        VisitorService::trackLater(request(), Portfolio::class);
    }

    public function render()
    {
        return view('livewire.portfolio-contact-form');
    }
}
