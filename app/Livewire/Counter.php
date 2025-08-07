<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{
    public $count = 0;
    public $name = "Rainor";

    public function mount()
    {
        // This method is called when the component is initialized
        $this->count = 0; // Reset count to 0 on mount
    }
    
    public function increment()
    {
        $this->count++;
    }
    
    public function decrement()
    {
        $this->count--;
    }

    public function render()
    {
        return view('livewire.counter');
    }

}
