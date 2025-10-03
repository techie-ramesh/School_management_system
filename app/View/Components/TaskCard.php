<?php

namespace App\View\Components;

use Illuminate\View\Component;

class TaskCard extends Component
{
    public $title;
    public $description;
    public $priority;
    public $status;
    public $avatar;

    public function __construct($title, $description, $priority, $status, $avatar)
    {
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
        $this->avatar = $avatar;
    }

    public function render()
    {
        return view('components.task-card');
    }
}
