<?php
namespace App\View\Components;

use Illuminate\View\Component;

class FacebookShare extends Component
{
    public $url;
    public $title;
    public $description;
    public $image;

    public function __construct($url, $title = null, $description = null, $image = null)
    {
        $this->url = $url;
        $this->title = $title;
        $this->description = $description;
        $this->image = $image;
    }

    public function render()
    {
        return view('components.facebook-share');
    }
}

