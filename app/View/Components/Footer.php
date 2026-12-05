<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Footer extends Component
{
    public function __construct(
    ) {}

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <c-divider class="mb-6" />
            <div class="text-center text-sm text-base-content/70 pb-40">
                Made with
                <c-icon name="heart-handshake" class="text-accent w-4 h-4" />
                by 
                <c-link link="https://feichtinger.dev" label="Rea Feichtinger" class="hover:text-base-content" external />
                and
                <c-link link="https://github.com/reafeichtinger/bellis-ui/graphs/contributors" label="contributors" class="hover:text-base-content -me-0.5" external />.
            </div>
        BLADE;
    }
}
