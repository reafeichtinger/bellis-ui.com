<x-layouts.base>
    {{-- blade-formatter-disable --}}
    @php
        $menu = [
            'actions' => [
                'title' => 'Actions',
                'icon' => 'mouse-pointer-click',
                'items' => [
                    ['label' => 'Button', 'link' => '/components/button'],
                    ['label' => 'Dropdown', 'link' => '/components/dropdown'],
                    ['label' => 'Link', 'link' => '/components/link'],
                    ['label' => 'Modal', 'link' => '/components/modal'],
                    ['label' => 'FAB / Speed Dial', 'link' => '/components/fab'],
                    ['label' => 'Swap', 'link' => '/components/swap'],
                    ['label' => 'Theme Toggle', 'link' => '/components/theme-toggle'],
                ],
            ],
            'data-display' => [
                'title' => 'Data display',
                'icon' => 'app-window',
                'items' => [
                    ['label' => 'Accordion', 'link' => '/components/accordion'],
                    ['label' => 'Avatar', 'link' => '/components/avatar'],
                    ['label' => 'Badge', 'link' => '/components/badge'],
                    ['label' => 'Card', 'link' => '/components/card'],
                    ['label' => 'Carousel', 'link' => '/components/carousel'],
                    ['label' => 'Collapse', 'link' => '/components/collapse'],
                    ['label' => 'Icon', 'link' => '/components/icon'],
                    ['label' => 'Kbd', 'link' => '/components/kbd'],
                    ['label' => 'List Item', 'link' => '/components/list-item'],
                    ['label' => 'Statistic', 'link' => '/components/statistic'],
                    ['label' => 'Steps', 'link' => '/components/steps'],
                    ['label' => 'Table', 'link' => '/components/table', 'badge' => 'wip', 'badgeClass' => 'badge-info badge-soft'],
                    ['label' => 'Timeline', 'link' => '/components/timeline'],
                ],
            ],
            'data-input' => [
                'title' => 'Data input',
                'icon' => 'pencil-line',
                'items' => [
                    ['label' => 'Checkbox', 'link' => '/components/checkbox'],
                    ['label' => 'Choices', 'link' => '/components/choices', 'badge' => 'wip', 'badgeClass' => 'badge-info badge-soft'],
                    ['label' => 'Form', 'link' => '/components/form'],
                    ['label' => 'Group', 'link' => '/components/group'],
                    ['label' => 'Input color', 'link' => '/components/input-color'],
                    ['label' => 'Input date', 'link' => '/components/input-date'],
                    ['label' => 'Input datetime', 'link' => '/components/input-datetime'],
                    ['label' => 'Input email', 'link' => '/components/input-email'],
                    ['label' => 'Input file', 'link' => '/components/input-file'],
                    ['label' => 'Input number', 'link' => '/components/input-number'],
                    ['label' => 'Input password', 'link' => '/components/input-password'],
                    ['label' => 'Input phone', 'link' => '/components/input-tel'],
                    ['label' => 'Input search', 'link' => '/components/input-search'],
                    ['label' => 'Input time', 'link' => '/components/input-time'],
                    ['label' => 'Input url', 'link' => '/components/input-url'],
                    ['label' => 'Input', 'link' => '/components/input'],
                    ['label' => 'Pin', 'link' => '/components/pin'],
                    ['label' => 'Radio', 'link' => '/components/radio'],
                    ['label' => 'Range slider', 'link' => '/components/range'],
                    ['label' => 'Rating', 'link' => '/components/rating'],
                    ['label' => 'Select', 'link' => '/components/select'],
                    ['label' => 'Tags', 'link' => '/components/tags', 'badge' => 'wip', 'badgeClass' => 'badge-info badge-soft'],
                    ['label' => 'Textarea', 'link' => '/components/textarea'],
                    ['label' => 'Toggle', 'link' => '/components/toggle'],
                ],
            ],
            'feedback' => [
                'title' => 'Feedback',
                'icon' => 'message-circle-more',
                'items' => [
                    ['label' => 'Alert', 'link' => '/components/alert'],
                    ['label' => 'Loading', 'link' => '/components/loading'],
                    ['label' => 'Popover', 'link' => '/components/popover'],
                    ['label' => 'Progress', 'link' => '/components/progress'],
                    ['label' => 'Toast', 'link' => '/components/toast'],
                    ['label' => 'Validation group', 'link' => '/components/validation-group'],
                ],
            ],
            'layout' => [
                'title' => 'Navigation & Layout',
                'icon' => 'cable',
                'items' => [
                    ['label' => 'Breadcrumbs', 'link' => '/components/breadcrumbs'],
                    ['label' => 'Drawer', 'link' => '/components/drawer'],
                    ['label' => 'Dock / Bottom Navigation', 'link' => '/components/dock'],
                    ['label' => 'Header', 'link' => '/components/header'],
                    ['label' => 'Layouts', 'link' => '/components/layout'],
                    ['label' => 'Menu', 'link' => '/components/menu'],
                    ['label' => 'Resizable', 'link' => '/components/resizable'],
                    ['label' => 'Sidebar', 'link' => '/components/sidebar', 'badge' => 'wip', 'badgeClass' => 'badge-info badge-soft'],
                    ['label' => 'Tabs', 'link' => '/components/tabs'],
                    ['label' => 'TOC (Table of contents)', 'link' => '/components/toc'],
                ],
            ],
            'third-party' => [
                'title' => 'Third-party',
                'icon' => 'puzzle',
                'items' => [
                    ['label' => 'Signature pad', 'link' => '/components/signature-pad'],
                ],
            ]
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

        <c-slot:sidebar><x-sidebar title="Components" :menu="$menu" /></c-slot:sidebar>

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
