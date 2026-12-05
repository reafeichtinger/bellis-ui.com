<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ImproveThisPageLink extends Component
{
    public function __construct(
        public string $link,
        public string $tooltip = 'Help us improve this page',
    ) {}

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <c-button icon="github" :link="$link" class="btn-ghost btn-circle tooltip-end!" :tooltip="$tooltip" external />
        BLADE;
    }
}
