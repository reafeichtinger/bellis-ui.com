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

    <x-heading title="Iconset / Icons"
        subtitle="You can fully customize the iconset that is used. Lucide icons are used by default but you can fully switch to a different iconset and remove the dependency. All icons that are used inside of components are changable from the config." />

    <p class="text-sm text-base-content/65">
        First, install any iconset(s) of your choosing from
        <c-link label="Blade icons" link="https://blade-ui-kit.com/blade-icons" external />.
        In this example we'll switch from the default
        <c-link label="Lucide Icons" link="https://github.com/mallardduck/blade-lucide-icons" external />
        to
        <c-link label="Heroicons" link="https://github.com/driesvints/blade-heroicons" external />.
    </p>

    <x-code-only language="shell">
        @verbatim
            composer require blade-ui-kit/blade-heroicons
        @endverbatim
    </x-code-only>

    <p class="text-sm text-base-content/65">
        Then make sure your config is published and change the
        <code class="text-xs">iconset</code>
        config to your newly installed iconset.
    </p>

    <x-code-only language="php">
        {{-- blade-formatter-disable --}}
        @verbatim
            [
                /**
                 * Default iconset.
                 *
                 * Find your iconset on https://blade-ui-kit.com/blade-icons.
                 */
                'iconset' => 'heroicon', // Change this line

                ...
            ]
        @endverbatim
        {{-- blade-formatter-enable --}}
    </x-code-only>

    <p class="text-sm text-base-content/65">
        Then make sure all
        <code class="text-xs">*_icon</code>
        configs point to existing icons for your iconset. If you have an existing project this is also the time to
        replace all your icons you are manually defining anywhere in your project. This is an example of replacing only
        the default dropdown icon with its
        <c-link label="Heroicon" link="https://github.com/driesvints/blade-heroicons" external />
        variant:
    </p>

    <c-alert icon="badge-info" class="alert-info"
        title="Make sure to replace all `*_icon` keys with an icon that exists in your chosen icon set." />

    <x-code-only language="php">
        {{-- blade-formatter-disable --}}
        @verbatim
            /**
             * Component specific settings.
             */
            'components' => [
                ...

                'dropdown' => [
                    // The icon to use as the default trigger.
                    'trigger_icon' => 'o-chevron-down',
                ],

                ...
            ]
        @endverbatim
        {{-- blade-formatter-enable --}}
    </x-code-only>

    <p class="text-sm text-base-content/65">
        Once all icons are replaced you can remove the
        <c-link label="Lucide Icons" link="https://github.com/mallardduck/blade-lucide-icons" external />
        dependency.
    </p>

    <x-code-only language="shell">
        @verbatim
            composer remove mallardduck/blade-lucide-icons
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

    <x-heading level="h3" title="Shared"
        subtitle="Some components use the same patterns so the config can be shared. You can find these configs under the path `bellis-ui.components.shared`. Currently there is only one shared key that is used by all `input` components, meaning all components that have a label with an info icon option." />

    <x-code-only language="php">
        @verbatim
            // The icon to use for the info popover on various input components.
            'info_icon' => 'circle-question-mark',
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

    <c-divider class="py-4" />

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

    <c-divider class="py-4" />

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

    <c-divider class="py-4" />

    <x-heading level="h3" title="Dropdown"
        subtitle="The config path for the dropdown component is `bellis-ui.components.dropdown`." />

    <x-heading level="h4" title="trigger_icon">
        <x-slot:subtitle>
            <p>
                The icon to use for trigger. The default value is
                <code class="text-xs">chevron-down</code>.
            </p>
        </x-slot:subtitle>
    </x-heading>

    <x-code-only language="php">
        @verbatim
            'trigger_icon' => 'chevron-down',
        @endverbatim
    </x-code-only>

    <c-divider class="py-4" />

    <x-heading level="h3" title="FAB"
        subtitle="The config path for the FAB component is `bellis-ui.components.fab`." />

    <x-heading level="h4" title="spinner_class">
        <x-slot:subtitle>
            <p>
                The class to use for the FAB loading state. The default value is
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

    <c-divider class="py-4" />

    <x-heading level="h3" title="FAB item"
        subtitle="The config path for the FAB item component is `bellis-ui.components.fab_item`." />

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
                The class to use for the FAB item loading state. The default value is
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

    <c-divider class="py-4" />

    <x-heading level="h3" title="Menu item"
        subtitle="The config path for the menu item component is `bellis-ui.components.menu_item`." />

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
                The class to use for the menu loading state. The default value is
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

    <c-divider class="py-4" />

    <x-heading level="h3" title="Statistic"
        subtitle="The config path for the statistic component is `bellis-ui.components.stat`." />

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

    <c-divider class="py-4" />

    <x-heading level="h3" title="Swap"
        subtitle="The config path for the swap component is `bellis-ui.components.swap`." />

    <x-heading level="h4" title="true_icon">
        <x-slot:subtitle>
            <p>
                The icon to use for the true state. The default value is
                <code class="text-xs">sun</code>.
            </p>
        </x-slot:subtitle>
    </x-heading>

    <x-code-only language="php">
        @verbatim
            'true_icon' => 'sun',
        @endverbatim
    </x-code-only>

    <x-heading level="h4" title="false_icon">
        <x-slot:subtitle>
            <p>
                The icon to use for the false state. The default value is
                <code class="text-xs">moon</code>.
            </p>
        </x-slot:subtitle>
    </x-heading>

    <x-code-only language="php">
        @verbatim
            'false_icon' => 'moon',
        @endverbatim
    </x-code-only>

    <c-divider class="py-4" />

    <x-heading level="h3" title="Theme toggle"
        subtitle="The config path for the theme toggle component is `bellis-ui.components.theme_toggle`." />

    <x-heading level="h4" title="light_icon">
        <x-slot:subtitle>
            <p>
                The icon to use for the light theme. The default value is
                <code class="text-xs">sun</code>.
            </p>
        </x-slot:subtitle>
    </x-heading>

    <x-code-only language="php">
        @verbatim
            'light_icon' => 'sun',
        @endverbatim
    </x-code-only>

    <x-heading level="h4" title="dark_icon">
        <x-slot:subtitle>
            <p>
                The icon to use for the dark theme. The default value is
                <code class="text-xs">moon</code>.
            </p>
        </x-slot:subtitle>
    </x-heading>

    <x-code-only language="php">
        @verbatim
            'dark_icon' => 'moon',
        @endverbatim
    </x-code-only>

    <c-divider class="py-4" />

    <x-heading level="h3" title="Validation"
        subtitle="The config path for the validation component is `bellis-ui.components.validation`." />

    <x-heading level="h4" title="dismiss_icon">
        <x-slot:subtitle>
            <p>
                The icon to use for the dismiss button. The default value is
                <code class="text-xs">x</code>.
            </p>
        </x-slot:subtitle>
    </x-heading>

    <x-code-only language="php">
        @verbatim
            'dismiss_icon' => 'x',
        @endverbatim
    </x-code-only>
</div>
