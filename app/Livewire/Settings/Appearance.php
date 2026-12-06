<?php

namespace App\Livewire\Settings;

use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Settings · Appearance')]
class Appearance extends Component
{
    public function render()
    {
        return view('livewire.settings.appearance');
    }
}
