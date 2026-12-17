<?php

namespace App\Livewire;

use Livewire\Attributes\Url;
use Livewire\Component;

class Search extends Component
{
    #[Url]
    public string $x = '';

    public int $clicks = 0;

    public function increment(): void
    {
        $this->clicks++;
    }

    public function render()
    {
        return view('livewire.search');
    }
}
