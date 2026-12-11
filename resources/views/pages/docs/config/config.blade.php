<div class="doc">
    <x-heading title="Config" level="h1">
        <c-slot:end>
            {{-- GitHub --}}
            <x-improve-this-page-link
                link="https://github.com/reafeichtinger/bellis-ui.com/tree/main/resources/views/pages/docs/config/config.blade.php" />
        </c-slot:end>
    </x-heading>

    <p class="text-sm text-base-content/65">
        In order to change any of the default config values you need to publish the config file first.
    </p>

    <x-code-only language="shell">
        @verbatim
            php artisan vendor:publish --tag bellis-ui.config
        @endverbatim
    </x-code-only>

    <x-heading title="Components"
        subtitle="Many components have options to globally customize them via the config file." />

    <c-alert icon="badge-info" class="alert-info"
        title="Make sure tailwindcss is looking in the config file for classes. Otherwise they might not get compiled." />

    <p class="text-sm text-base-content/65">
        In order to make tailwindcss consider your custom config file add this to your app.css:
    </p>

    <x-code-only language="css">
        @verbatim
            @source "../../config/bellis-ui.php";
        @endverbatim
    </x-code-only>

    <x-heading level="h3" title="Button"
        subtitle="The config path for the button component is `bellis-ui.components.button`." />

    <x-heading level="h4" title="tooltip_class">
        <x-slot:subtitle>
            <p>
                The class to use for tooltips. Can be used to hide tooltips on mobile. The default value is
                <code class="text-xs">tooltip</code>.
                This means the tooltip will be shown for all screen sizes. </br>
                If you want to only show tooltips on larger devices you can set the value to
                <code class="text-xs">lg:tooltip</code>.
                Of course any other breakpoints are also supported.
            </p>
        </x-slot:subtitle>
    </x-heading>

    <x-code-only language="php">
        @verbatim
            'tooltip_class' => 'tooltip',
        @endverbatim
    </x-code-only>

    <x-heading level="h4" title="spinner_class">
        <x-slot:subtitle>
            <p>
                The class to use for the buttons loading state. The default value is
                <code class="text-xs">loading-spinner</code>.
                Any of the
                <c-link link="https://daisyui.com/components/loading/" label="daisyUI loading styles" external />
                are supported. For example you could set the value to
                <code class="text-xs">loading-dots</code>.
            </p>
        </x-slot:subtitle>
    </x-heading>

    <x-code-only language="php">
        @verbatim
            'spinner_class' => 'loading-spinner',
        @endverbatim
    </x-code-only>

    <x-heading level="h3" title="Breadcrumbs"
        subtitle="The config path for the breadcrumbs component is `bellis-ui.components.breadcrumbs`." />

    <x-heading level="h4" title="separator_icon">
        <x-slot:subtitle>
            <p>
                The icon to use as the default separator. The default value is
                <code class="text-xs">chevron-right</code>.
                This can still be overwritten by providing the
                <code class="text-xs">separator</code>
                attribute on component use.
            </p>
        </x-slot:subtitle>
    </x-heading>

    <x-code-only language="php">
        @verbatim
            'separator_icon' => 'chevron-right',
        @endverbatim
    </x-code-only>

    <x-heading level="h3" title="Carousel"
        subtitle="The config path for the carousel component is `bellis-ui.components.carousel`." />

    <x-heading level="h4" title="prev_icon / next_icon">
        <x-slot:subtitle>
            <p>
                The icon to use for the previous and next buttons. The default value is
                <code class="text-xs">chevron-left</code>
                and
                <code class="text-xs">chevron-right</code>.
            </p>
        </x-slot:subtitle>
    </x-heading>

    <x-code-only language="php">
        @verbatim
            'prev_icon' => 'chevron-left',
            'next_icon' => 'chevron-right',
        @endverbatim
    </x-code-only>

    <x-heading title="Iconset / Icons"
        subtitle="You can fully customize the iconset that is used. Lucide icons are used by default but you can fully switch to a different iconset and remove the dependency. All icons that are used inside of components are changable from the config." />

    <c-alert icon="badge-info" class="alert-info"
        title="Make sure to replace all `*_icon` keys with an icon that exists in your chosen icon set." />

    {{-- TODO: Documentation --}}
    <div class="flex flex-col items-center mt-6 animate-pulse">
        <c-icon name="mound-shovel" class="h-24 w-24" />
        <p class="text-xl font-bold">Coming soon...</p>
    </div>
</div>
