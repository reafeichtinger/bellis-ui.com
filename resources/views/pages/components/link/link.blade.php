<div class="doc">
    <x-heading title="Link" level="h1">
        <c-slot:end>
            {{-- daisyUI --}}
            <x-daisy-ui-link link="https://daisyui.com/components/link/" />
            {{-- GitHub --}}
            <x-improve-this-page-link
                link="https://github.com/reafeichtinger/bellis-ui.com/tree/main/resources/views/pages/components/link/link.blade.php" />
        </c-slot:end>
    </x-heading>

    <x-component-api :class-name="Bellis\View\Components\Bellis\Link::class" />

    <c-alert icon="badge-info" class="alert-info">
        If you need a button style link check out the
        <c-link link="/components/button">Button</c-link>
        component.
    </c-alert>

    {{-- Content --}}
    <x-heading title="Content" />
    <x-code language="blade" render-class="flex flex-wrap gap-2">
        @verbatim
            {{-- Label --}}
            <c-link label="With label" />

            {{-- Slot --}}
            <c-link>With slot</c-link>
        @endverbatim
    </x-code>

    {{-- Colors --}}
    <x-heading title="Colors" />
    <x-code language="blade" render-class="flex flex-wrap gap-2">
        @verbatim
            <c-link label="Default" />
            <c-link label="Neutral" class="link-neutral" />
            <c-link label="Primary" class="link-primary" />
            <c-link label="Secondary" class="link-secondary" />
            <c-link label="Accent" class="link-accent" />
            <c-link label="Info" class="link-info" />
            <c-link label="Success" class="link-success" />
            <c-link label="Warning" class="link-warning" />
            <c-link label="Error" class="link-error" />
        @endverbatim
    </x-code>

    {{-- Underline only on hover --}}
    <x-heading title="Underline only on hover" />
    <x-code language="blade" render-class="flex flex-wrap gap-2">
        @verbatim
            {{-- NOTE: `link-hover` --}}
            <c-link label="Underline on hover" class="link-hover" />
        @endverbatim
    </x-code>

    {{-- Never underline --}}
    <x-heading title="Never underline" />
    <x-code language="blade" render-class="flex flex-wrap gap-2">
        @verbatim
            {{-- NOTE: `link-hover` --}}
            <c-link label="Underline on hover" class="no-underline" />
        @endverbatim
    </x-code>

    {{-- External links / no-wire-navigate --}}
    <x-heading title="External links / no-wire-navigate" />
    <x-code language="blade" render-class="flex flex-wrap gap-2">
        @verbatim
            {{--  Uses `wire:navigate` by default --}}
            <c-link label="Go to installation" link="/docs/install" />

            {{--  NOTE: `no-wire-navigate` --}}
            <c-link label="Landing page" link="/" no-wire-navigate />

            {{--  NOTE: `external` for external links  --}}
            <c-link label="External website" link="https://feichtinger.dev" external />
        @endverbatim
    </x-code>

    {{-- Using button --}}
    <x-heading title="Using button" />
    <x-code language="blade" render-class="flex flex-wrap gap-2">
        @verbatim
            {{--  Uses `wire:navigate` by default --}}
            <c-button label="Go to installation" link="/docs/install" class="btn-ghost underline" />

            {{--  NOTE: `no-wire-navigate` --}}
            <c-button label="Landing page" link="/" no-wire-navigate class="btn-ghost" />

            {{--  NOTE: `external` for external links  --}}
            <c-button label="External website" link="https://feichtinger.dev" external />
        @endverbatim
    </x-code>
</div>
