<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Dock extends Component
{
    public function __construct(
        public bool $showMenu = true,
    ) {}

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <c-dock class="border-t border-base-content/15 bg-white/75 dark:bg-base-200/90 rounded-t-field backdrop-blur-md lg:hidden"
                active-by-route active-class="after:bg-primary" wire:transition.navigate="dock">
                <c-dock-item icon="book-open-text" label="Docs" link="/docs" x-ripple.before />
                <c-dock-item icon="shapes" label="Components" link="/components" x-ripple.before />
                <c-divider vertical class="max-w-1" style="--border: 1px" />
                @if ($showMenu)
                    <c-dock-item icon="menu" label="Menu" class="max-w-16 text-secondary/75" x-on:click="$dispatch('show-main-navigation')" x-ripple.before />
                @else
                    <c-dock-item icon="hand-heart" label="Donate" class="max-w-16 text-secondary/75" link="https://github.com/sponsors/reafeichtinger" external x-ripple.before />
                @endif
                <c-dock-item icon="search" label="Search" class="max-w-16 text-secondary/75" x-on:click="document.getElementById('docsearch').querySelector('button').click()" x-ripple.before />
            </c-dock>
        BLADE;
    }
}
