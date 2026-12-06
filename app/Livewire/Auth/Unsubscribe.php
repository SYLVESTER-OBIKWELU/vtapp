<?php

namespace App\Livewire\Auth;

use App\Models\NewsLetter;
use Livewire\Component;

class Unsubscribe extends Component
{
    public string $email = '';

    public bool $done = false;

    public function mount(): void
    {
        // Newsletter links can pre-fill the address: /unsubscribe?email=...
        $this->email = (string) request()->query('email', '');
    }

    public function unsubscribe(): void
    {
        $this->email = strtolower(trim($this->email));
        $this->validate(['email' => 'required|email|max:190']);

        $deleted = NewsLetter::where('email', $this->email)->delete();
        if (! $deleted) {
            $this->addError('email', 'This address is not on our newsletter list.');

            return;
        }

        $this->done = true;
    }

    public function render()
    {
        return view('livewire.auth.unsubscribe');
    }
}
