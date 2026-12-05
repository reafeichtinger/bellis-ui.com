<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Toc extends Component
{
    public function __construct(
        public ?string $title = null,
        public array $headings = ['h1', 'h2', 'h3', 'h4'],
    ) {}

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            <c-resizable start persist id="resizable-toc" class="sticky top-18 min-w-32 w-60 max-w-96 ps-4" wire:transition.navigate="toc" content-class="relative">
                <div class="group list-none min-h-[calc(100vh-6rem)] max-h-[calc(100vh-6rem)] pb-32 pt-6 overflow-y-auto overflow-x-clip px-1">
                    <c-menu-title icon="table-of-contents" title="On this page"
                        class="text-base-content/50 uppercase font-normal text-xs -ms-4"
                        icon-class="transition-transform group-hover:-rotate-10 scale-95 group-hover:scale-105" />
                    <c-toc class="text-sm border-s border-base-content/25" ignore="[id^='toc-example']" :headings="$headings" />
                </div>
            </c-resizable>
        BLADE;
    }
}
