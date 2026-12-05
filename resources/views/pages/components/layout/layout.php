<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new
#[Layout('layouts.components')]
class extends Component
{
    public array $layout = [
        'top' => true,
        'navbar' => true,
        'start' => true,
        'sidebar' => true,
        'sidebar_end' => true,
        'end' => true,
        'footer' => true,
        'bottom' => true,
    ];
};
