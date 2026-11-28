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

    <x-code language="blade">
        @verbatim
            <c-button label="Default" x-ripple />
        @endverbatim
    </x-code>


    <c-h3 title="Custom duration" subtitle="You can customize the duration in seconds or milliseconds." />

    <x-code language="blade">
        @verbatim
            <c-button label="2 Seconds" x-ripple.duration.2s />
            <c-button label="1.5 Seconds" x-ripple.duration.1_5s />
            <c-button label="250 Milliseconds" x-ripple.duration.250ms />
        @endverbatim
    </x-code>

    <c-h3 title="Custom radius" subtitle="You can customize the border radius in px, rem or %." />

    <x-code language="blade">
        @verbatim
            <c-button label="0 Pixel" x-ripple.radius.0px />
            <c-button label="3 Rem" x-ripple.radius.3rem />
            <c-button label="25 Percent" x-ripple.radius.25% />
        @endverbatim
    </x-code>

    {{-- <x-markdown theme="aurora-x">



        ### Custom radius

        You can customize the border radius in px, rem or %.

        ```html
        <button x-ripple.radius.0px>0 Pixel</button>
        <button x-ripple.radius.3rem>3 Rem</button>
        <button x-ripple.radius.25%>25 Percent</button>
        ```

        ### Custom color

        You can customize the color with builtin colors, hex or variables.

        ```html
        <button x-ripple.color.red>Builtin color</button>
        <button x-ripple.color.#f00>Short hex</button>
        <button x-ripple.color.#ff0000>Long hex</button>
        <button x-ripple.color.--some-color>Variable</button>
        ```

        ### Custom opacity

        You can customize the opacity.

        ```html
        <button x-ripple.opacity.0>Invisible</button>
        <button x-ripple.opacity.0_5>50% Visible</button>
        <button x-ripple.opacity.1>100% Visible</button>
        ```

        ### Custom animation timing

        You can customize the animation timing function.

        ```html
        <button x-ripple.timing.ease>ease</button>
        <button x-ripple.timing.ease-in>ease-in</button>
        <button x-ripple.timing.ease-out>ease-out</button>
        <button x-ripple.timing.ease-in-out>ease-in-out</button>
        <button x-ripple.timing.linear>linear</button>
        ```

        ### Using ::before instead of ::after

        By default the ripple is placed in the ::after pseudo-element. If that is already used by your element you
        can
        switch to ::before instead.

        ```html
        <button x-ripple.before>ease</button>
        ```


        ### Customizing via css variables

        All modifiers can also be set via css by setting the respective variable. This allows you to set global
        defaults
        or regional ones.

        Global default:
        ```css
        * {
        --ripple-duration: 2s;
        --ripple-radius: 100px;
        --ripple-color: red;
        --ripple-timing: linear;
        --ripple-opacity: 1;
        }
        ```

        Regional default:
        ```html
        <div
            style="
    --ripple-duration: 2s; --ripple-radius: 100px; --ripple-color: red; 
    --ripple-timing: linear; --ripple-opacity: 1;">
            ...
            <button x-ripple>Some buton</button>
            ...
        </div>
        ```

        Local:
        ```html
        <button x-ripple
            style="
    --ripple-duration: 2s; --ripple-radius: 100px; --ripple-color: red; 
    --ripple-timing: linear; --ripple-opacity: 1;">
            Some buton
        </button>
        ```

        ## Contributing

        1. Clone the repository.
        2. Run `npm install`.
        3. Make whatever changes you want.
        4. Run `npm run build` to build your changed files.
        5. Either use the build files directly or use something like
        [vercel/serve](https://www.npmjs.com/package/serve)
        to locally test your changes.

        ## License

        MIT
    </x-markdown> --}}
</div>
