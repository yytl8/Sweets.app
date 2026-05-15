<?php

namespace App\View\Components;

use Illuminate\View\Component;

class SoftButton extends Component
{
    public $color;
    public $text;
    public $href;

    public function __construct($color = 'blue', $text = 'Click Me', $href = '#')
    {
        $this->color = $color;
        $this->text = $text;
        $this->href = $href;
    }

    public function render()
    {
        return view('components.soft-button');
    }
}
