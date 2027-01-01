<?php

namespace App\Livewire\Demos;

use App\Traits\DemoTrait;
use Livewire\Component;

class Tailwind4 extends Component
{
    use DemoTrait;

    public function mount()
    {
        $this->originalTheme = 'tw4';
    }

    public function render()
    {
        $this->prepareDemo();

        return view('page.tablecomponent')->layout('layouts.tw4');

    }
}
