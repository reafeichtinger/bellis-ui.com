<?php

use Livewire\Attributes\Layout;
use Livewire\Component;

new
#[Layout('layouts.components')]
class extends Component
{
    public array $users = [
        ['id' => 1, 'name' => 'Rea Feichtinger', 'address' => ['city' => 'London']],
        ['id' => 2, 'name' => 'Jon Doe', 'address' => ['city' => 'Paris']],
        ['id' => 3, 'name' => 'Marsha P. Johnson', 'address' => ['city' => 'New York']],
    ];
    public array $headers = [
        ['key' => 'name', 'label' => 'Full Name'],
        ['key' => 'address.city', 'label' => 'City'],
    ];
};
