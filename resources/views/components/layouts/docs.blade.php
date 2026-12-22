<x-layouts.base>
    {{-- blade-formatter-disable --}}
    @php
        $menu = [
            'getting-started' => [
                'title' => 'Gettings started',
                'icon' => 'sparkles',
                'items' => [
                    ['label' => 'Installation', 'link' => '/docs/install'],
                    ['label' => 'Config', 'link' => '/docs/config'],
                    ['label' => 'Translations', 'link' => '/docs/translations', 'badge' => 'wip', 'badgeClass' => 'badge-info badge-soft'],
                    ['label' => 'Themes', 'link' => '/docs/themes', 'badge' => 'wip', 'badgeClass' => 'badge-info badge-soft'],
                    ['label' => 'Contributing', 'link' => '/docs/contributing', 'badge' => 'wip', 'badgeClass' => 'badge-info badge-soft'],
                ],
            ],
            'extras' => [
                'title' => 'Extras',
                'icon' => 'puzzle',
                'items' => [
                    ['label' => 'Ripple effect', 'link' => '/docs/ripple'],
                ],
            ],
        ];
    @endphp
    {{-- blade-formatter-enable --}}

    <c-layout class="max-w-screen">
        <c-slot:top>
            {{-- Alert --}}
            <c-alert icon="megaphone" class="alert-error alert-soft rounded-none" wire:transition.navigate="alert"
                title="This project is currently in alpha. Expect regular breaking changes until v1.0.0 is released." />
        </c-slot:top>

        <c-slot:navbar class="sticky top-0 z-10"><x-navbar /></c-slot:navbar>

        <c-slot:sidebar><x-sidebar title="Documentation" :menu="$menu" /></c-slot:sidebar>

        <div id="main-content" wire:transition.navigate="content" class="flex-1 px-3 py-8 lg:p-12">
            <div class="block lg:hidden pb-6">
                <c-menu-title icon="table-of-contents" title="On this page"
                    class="text-base-content/50 uppercase font-normal text-xs -ms-4"
                    icon-class="transition-transform group-hover:-rotate-10 scale-95 group-hover:scale-105" />
                <c-toc class="text-sm border-s border-base-content/25" ignore="[id^='toc-example']"
                    :headings="['h1', 'h2', 'h3', 'h4']" />
            </div>
            {{ $slot }}
        </div>

        <c-slot:sidebar-end class="hidden lg:block"><x-toc /></c-slot:sidebar-end>

        <c-slot:footer><x-footer /></c-slot:footer>

        {{-- Dock --}}
        <x-dock />
    </c-layout>
</x-layouts.base>
