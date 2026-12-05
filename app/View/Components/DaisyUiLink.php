<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DaisyUiLink extends Component
{
    public function __construct(
        public string $link,
    ) {}

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <c-button :link="$link" class="btn-ghost btn-circle tooltip-end!" tooltip="View daisyUI docs" external>
                <img src="/svg/daisyui.svg" class="object-contain w-6 h-6" />
            </c-button>
        BLADE;
    }
}
