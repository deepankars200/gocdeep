<?php
namespace App\View\Components;

use Illuminate\View\Component;

class XShare extends Component
{
    public $url;
    public $name; // Add this

    public function __construct($url, $name = null) // Default to null
    {
        $this->url = $url;
        $this->name = $name; // Assign blog data
    }

    public function render()
    {
        return view('components.x-share'); // Ensure this file exists
    }
}
