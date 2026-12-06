<?php

namespace App\Livewire;

use App\Livewire\Concerns\SubmitsEnquiry;
use App\Services\VisitorService;
use Livewire\Component;

class ContactForm extends Component
{
    use SubmitsEnquiry;

    public function mount(): void
    {
        // Recorded after the response, so the page never waits for the location lookup.
        VisitorService::trackLater(request());
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
