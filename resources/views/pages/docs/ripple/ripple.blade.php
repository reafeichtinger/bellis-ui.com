<div class="flex flex-col space-y-6">
    <x-heading title="Ripple effect" level="h1">
        <c-slot:end>
            {{-- GitHub --}}
            <c-button icon="github"
                link="https://github.com/reafeichtinger/bellis-ui.com/tree/main/resources/views/pages/docs/ripple/ripple.blade.php"
                class="btn-ghost btn-circle" tooltip="Help us improve this page" external />
        </c-slot:end>
    </x-heading>

    <p class="mt-2">
        In order to provide a more native feel we have built the
        <code class="text-xs">alpinejs-ripple</code>
        plugin for AlpineJs. This plugin adds a directive
        <code class="text-xs">x-ripple</code>
        that adds a ripple effect on click / touch.
        This plugin can be used with and without bellisUI.
    </p>

    <c-h2 title="alpinejs-ripple">
        <c-slot:end>
            {{-- GitHub --}}
            <c-button icon="github" link="https://github.com/reafeichtinger/alpinejs-ripple"
                class="btn-ghost btn-circle" tooltip="GitHub repository" external />
        </c-slot:end>
    </c-h2>

    <div class="flex flex-row gap-2">
        <img src="https://img.shields.io/npm/v/alpinejs-ripple" alt="Package version" />
        <img src="https://img.shields.io/npm/dy/alpinejs-ripple" alt="NPM Downloads" />
        <img src="https://img.shields.io/github/license/reafeichtinger/alpinejs-ripple" alt="Package License" />
        <img src="https://img.shields.io/bundlejs/size/alpinejs-ripple" alt="NPM package minimized gzipped size" />
    </div>

    <p>
        A simple yet powerful alpinejs directive to add ripple effects to any element using the `::before` or
        `::after`
        css selectors. No new elements are added to the DOM making this very stable. Simply use the directive
        `x-ripple`
        on any HTML element.
    </p>

    <p>
        The package is minimal and simple. We are using the following css classes so make sure you are not
        overwriting
        them by accident:
    </p>

    <ul class="list-disc ms-6">
        <li><code class="text-xs">.ripple</code></li>
        <li><code class="text-xs">.ripple-before</code></li>
        <li><code class="text-xs">.ripple-after</code></li>
        <li><code class="text-xs">.ripple--active</code></li>
    </ul>

    <c-h2 title="Install" />

    <c-h3 title="With a CDN" />

    <x-code-only language="html">
        @verbatim
            <script defer src="https://unpkg.com/alpinejs-ripple@latest/dist/ripple.min.js"></script>
            <link rel="stylesheet" href="https://unpkg.com/alpinejs-ripple@latest/dist/ripple.css">
            <!-- Make sure alpinejs is loaded after the plugin -->
            <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
        @endverbatim
    </x-code-only>

    <c-h3 title="With a Package Manager" subtitle="Choose whatever package manager you use." />

    <x-code-only language="shell">
        @verbatim
            npm install alpinejs-ripple
            # or
            yarn add alpinejs-ripple
            # or
            pnpm add alpinejs-ripple
        @endverbatim
    </x-code-only>

    <p class="text-sm text-base-content/65">
        Then load the Alpine plugin in your main javascript file. Make sure are manually bundling Livewire and Alpine as
        described
        <a href="https://livewire.laravel.com/docs/4.x/installation#manually-bundling-livewire-and-alpine"
            target="_blank" class="link hover:text-base-content">
            in the docs
        </a>.
    </p>

    <x-code-only language="js">
        @verbatim
            import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';

            // --- from here
            import Ripple from 'alpinejs-ripple'
            import 'alpinejs-ripple/dist/ripple.css' // Optional css import via js

            Alpine.plugin(Ripple)
            // --- to here

            Livewire.start();
        @endverbatim
    </x-code-only>

    <p class="text-sm text-base-content/65">
        You can also import the css separately. This is NOT NEEDED if you already imported it via cdn or javascript.
    </p>

    <x-code-only language="css">
        @verbatim
            @import 'alpinejs-ripple/dist/ripple.css';
        @endverbatim
    </x-code-only>

    <c-h2 title="Examples" />

    <c-h3 title="Default usage"
        subtitle="We are using sensible defaults that look good out of the box. Try clicking the button." />

    <x-code language="blade" render-class="flex flex-wrap gap-2">
        @verbatim
            <c-button label="Default" x-ripple />
        @endverbatim
    </x-code>


    <c-h3 title="Custom duration" subtitle="You can customize the duration in seconds or milliseconds." />

    <x-code language="blade" render-class="flex flex-wrap gap-2">
        @verbatim
            <c-button label="2 Seconds" x-ripple.duration.2s />
            <c-button label="1.5 Seconds" x-ripple.duration.1_5s />
            <c-button label="250 Milliseconds" x-ripple.duration.250ms />
        @endverbatim
    </x-code>

    <c-h3 title="Custom radius" subtitle="You can customize the border radius in px, rem or %." />

    <x-code language="blade" render-class="flex flex-wrap gap-2">
        @verbatim
            <c-button label="0 Pixel" x-ripple.radius.0px />
            <c-button label="3 Rem" x-ripple.radius.3rem />
            <c-button label="25 Percent" x-ripple.radius.25% />
        @endverbatim
    </x-code>

    <c-h3 title="Custom color" subtitle="You can customize the color with builtin colors, hex or variables." />

    <x-code language="blade" render-class="flex flex-wrap gap-2">
        @verbatim
            <c-button label="Builtin color" x-ripple.color.red />
            <c-button label="Short hex" x-ripple.color._f00 />
            <c-button label="Long hex" x-ripple.color._ff0000 />
            <c-button label="Variable" x-ripple.color.--color-error />
        @endverbatim
    </x-code>

    <c-h3 title="Custom opacity" subtitle="You can customize the opacity." />

    <x-code language="blade" render-class="flex flex-wrap gap-2">
        @verbatim
            <c-button label="Invisible" x-ripple.opacity.0 />
            <c-button label="50% Visible" x-ripple.opacity.0_5 />
            <c-button label="100% Visible" x-ripple.opacity.1 />
        @endverbatim
    </x-code>

    <c-h3 title="Custom animation timing" subtitle="You can customize the animation timing function." />

    <x-code language="blade" render-class="flex flex-wrap gap-2">
        @verbatim
            <c-button label="ease" x-ripple.timing.ease />
            <c-button label="ease-in" x-ripple.timing.ease-in />
            <c-button label="ease-out" x-ripple.timing.ease-out />
            <c-button label="ease-in-out" x-ripple.timing.ease-in-out />
            <c-button label="linear" x-ripple.timing.linear />
        @endverbatim
    </x-code>

    <c-h3 title="Using ::before instead of ::after"
        subtitle="By default the ripple is placed in the ::after pseudo-element. If that is already used by your element you can switch to ::before instead." />

    <x-code language="blade" render-class="flex flex-wrap gap-2">
        @verbatim
            <c-button label="Before" x-ripple.before />
        @endverbatim
    </x-code>

    <c-h3 title="Customizing via css variables"
        subtitle="All modifiers can also be set via css by setting the respective variable. This allows you to set global defaults or regional ones." />

    <p class="text-sm text-base-content/65">
        Global default:
    </p>

    <x-code-only language="css" render-class="flex flex-wrap gap-2">
        @verbatim
            * {
            --ripple-duration: 2s;
            --ripple-radius: 100px;
            --ripple-color: red;
            --ripple-timing: linear;
            --ripple-opacity: 1;
            }
        @endverbatim
    </x-code-only>

    <div
        style="--ripple-duration: 2s;
            --ripple-radius: 100px;
            --ripple-color: red;
            --ripple-timing: linear;
            --ripple-opacity: 1;">
        <x-code language="blade" render-class="flex flex-wrap gap-2">
            @verbatim
                <c-button label="Global" x-ripple />
            @endverbatim
        </x-code>
    </div>

    <p class="text-sm text-base-content/65">
        Regional default:
    </p>

    <x-code language="blade" render-class="flex flex-wrap gap-2">
        {{-- blade-formatter-disable --}}
        @verbatim
            <div style="
            --ripple-duration: 3s;
            --ripple-radius: 0;
            --ripple-color: blue;
            --ripple-timing: ease-out;
            --ripple-opacity: 0.75;">
                <c-button label="Regional" x-ripple />
            </div>
        @endverbatim
        {{-- blade-formatter-enable --}}
    </x-code>

    <p class="text-sm text-base-content/65">
        Local:
    </p>

    <x-code language="blade" render-class="flex flex-wrap gap-2">
        {{-- blade-formatter-disable --}}
        @verbatim
            <c-button label="Local" x-ripple style="
                --ripple-duration: 500ms;
                --ripple-radius: 25%;
                --ripple-color: green;
                --ripple-timing: ease-in;
                --ripple-opacity: 0.25;" 
            />
        @endverbatim
        {{-- blade-formatter-enable --}}
    </x-code>

    <c-h3 title="Button colors"
        subtitle="Here is an example of what the default ripple effect looks like on all button colors." />

    <x-code language="blade" render-class="flex flex-wrap gap-2">
        @verbatim
            <c-button label="Neutral" class="btn-neutral" x-ripple />
            <c-button label="Primary" class="btn-primary" x-ripple />
            <c-button label="Secondary" class="btn-secondary" x-ripple />
            <c-button label="Accent" class="btn-accent" x-ripple />
            <c-button label="Info" class="btn-info" x-ripple />
            <c-button label="Success" class="btn-success" x-ripple />
            <c-button label="Warning" class="btn-warning" x-ripple />
            <c-button label="Error" class="btn-error" x-ripple />

            <c-divider class="my-3" label="Soft colors" x-ripple />

            <c-button label="Neutral" class="btn-neutral btn-soft" x-ripple />
            <c-button label="Primary" class="btn-primary btn-soft" x-ripple />
            <c-button label="Secondary" class="btn-secondary btn-soft" x-ripple />
            <c-button label="Accent" class="btn-accent btn-soft" x-ripple />
            <c-button label="Info" class="btn-info btn-soft" x-ripple />
            <c-button label="Success" class="btn-success btn-soft" x-ripple />
            <c-button label="Warning" class="btn-warning btn-soft" x-ripple />
            <c-button label="Error" class="btn-error btn-soft" x-ripple />
        @endverbatim
    </x-code>

    <c-h3 title="Ripple effect on any element"
        subtitle="You are not limited to adding a ripple effect on buttons. You can actually add it on any element." />

    <x-code language="blade" render-class="grid grid-cols-1 lg:grid-cols-3 gap-2">
        @verbatim
            <c-card title="A card" subtitle="There is a ripple effect on the whole card" class="bg-base-200" shadow
                x-ripple />

            <div class="p-2 bg-base-200 rounded-box" x-ripple>
                A random div that has a ripple.
            </div>

            <label class="h-fit my-auto bg-base-200 p-2 rounded-box" x-ripple>
                <c-toggle label="Toggle" wire:model="value" description="This toggle is wrapped in a ripple label." />
            </label>

        @endverbatim
    </x-code>
</div>
