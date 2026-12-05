<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Sidebar extends Component
{
    public function __construct(
        public ?string $title = null,
        public array $menu = [],
    ) {}

    public function render(): View|Closure|string
    {
        return <<<'BLADE'
            {{-- Desktop --}}
            <c-resizable end id="resizable-sidebar" persist class="sticky top-18 min-w-24 w-64 max-w-96 hidden lg:block">
                <div class="min-h-[calc(100vh-6rem)] max-h-[calc(100vh-6rem)] overflow-y-auto overflow-x-clip pb-32 pt-6">
                    <c-menu active-by-route exact active-class="text-primary font-bold bellis-initial-scroll" class="hidden lg:block w-full" x-data="{ init() {
                        let els = $el.querySelectorAll('.bellis-initial-scroll');
                        els[els.length - 1]?.scrollIntoView({ behavior: 'instant', block: 'center' });
                    } }">
                        <c-menu-title :title="$title" class="text-base-content/50 uppercase font-normal text-xs" />
                        {{-- Sections --}}
                        @foreach ($menu as $section)
                            <div class="group">
                                <c-divider class="p-3" />
                                @if ($section['icon'] ?? (null || $section['title'] ?? null))
                                    <c-menu-title :icon="$section['icon'] ?? null" :title="$section['title'] ?? null"
                                        class="text-base-content/50 uppercase font-normal text-xs truncate"
                                        icon-class="transition-transform group-hover:-rotate-10 scale-95 group-hover:scale-105" />
                                @endif
                                {{-- Items --}}
                                @foreach ($section['items'] as $item)
                                    <x-sidebar-item :label="$item['label'] ?? null" :link="$item['link'] ?? null" :badge="$item['badge'] ?? null" :badge-class="$item['badgeClass'] ?? null" />
                                @endforeach
                            </div>
                        @endforeach
                    </c-menu>
                </div>
            </c-resizable>
            {{-- Mobile --}}
            <c-modal name="main-navigation" container-class="modal-bottom backdrop-blur-xs mt-px"
                class="border-t-(length:--border) border-base-content/15 p-2 rounded-t-2xl bg-white dark:bg-black">
                <c-menu class="menu-lg gap-2" active-by-route exact active-class="text-primary font-bold bellis-initial-scroll" x-data="{ init() {
                        let els = $el.querySelectorAll('.bellis-initial-scroll');
                        els[els.length - 1]?.scrollIntoView({ behavior: 'instant', block: 'center' });
                    } }" x-on:show-main-navigation.window="init()">
                    {{-- Header --}}
                    <div
                        class="text-base-content/50 uppercase font-normal text-xs px-3 flex items-center flex-row justify-between">
                        @if ($title)<span>{{ $title }}</span>@endif
                        <c-button icon="x" class="btn-ghost btn-circle text-base-content/50 -me-2.5"
                            x-on:click="close()" />
                    </div>
                    <c-divider class="px-3" />
                    {{-- Build sections --}}
                    @foreach ($menu as $section)
                        {{-- Actions --}}
                        <c-menu-sub :icon="$section['icon'] ?? null" :label="$section['title'] ?? null">
                            {{-- Build items --}}
                            @foreach ($section['items'] as $item)
                                <x-sidebar-item :label="$item['label'] ?? null" :link="$item['link'] ?? null" :badge="$item['badge'] ?? null" :badge-class="$item['badgeClass'] ?? null" />
                            @endforeach
                        </c-menu-sub>
                    @endforeach
                </c-menu>
            </c-modal>
        BLADE;
    }
}
