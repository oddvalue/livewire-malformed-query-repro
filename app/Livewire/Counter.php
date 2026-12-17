<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    public int $clicks = 0;

    public function increment(): void
    {
        $this->clicks++;
    }

    public function render()
    {
        return view('livewire.counter');
    }
}
