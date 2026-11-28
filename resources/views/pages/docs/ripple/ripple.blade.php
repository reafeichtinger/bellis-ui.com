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
        <li>.ripple</li>
        <li>.ripple-before</li>
        <li>.ripple-after</li>
        <li>.ripple--active</li>
    </ul>

    {{-- <x-markdown theme="aurora-x">
        This package has been developed for [bellisUI](https://bellis-ui.com/docs/ripple) but it can be used
        standalone
        as it is just an alpinejs plugin.

        ## Install

        ### With a CDN

        ```html
        <script defer src="https://unpkg.com/alpinejs-ripple@latest/dist/ripple.min.js"></script>
        <link rel="stylesheet" href="https://unpkg.com/alpinejs-ripple@latest/dist/ripple.css">

        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
        ```

        ### With a Package Manager

        Choose whatever package manager you use.

        ```shell
        npm install alpinejs-ripple

        yarn add alpinejs-ripple

        pnpm add alpinejs-ripple
        ```

        Then load the Alpine plugin in your main javascript file.

        ```js
        import Alpine from 'alpinejs'
        import Ripple from 'alpinejs-ripple'
        import 'alpinejs-ripple/dist/ripple.css' // Optional css import via js

        Alpine.plugin(Ripple)

        Alpine.start()
        ```

        You can also import the css separately. This is NOT NEEDED if you already imported it via cdn or javascript.

        ```css
        @import 'alpinejs-ripple/dist/ripple.css';
        ```

        ## Examples

        You can find a full example in the [index.html](./index.html) file.

        <p align="center">
            <img alt="A default example of the ripple effect on a button click." src="./media/preview.gif"
                height="128" title="Default example">
        </p>

        ### Default usage

        We are using sensible defaults that look good out of the box.

        ```html
        <button x-ripple></button>
        ```

        ### Custom duration

        You can customize the duration in seconds or milliseconds.

        ```html
        <button x-ripple.duration.2s>2 Seconds</button>
        <button x-ripple.duration.1_5s>1.5 Seconds</button>
        <button x-ripple.duration.250ms>250 Milliseconds</button>
        ```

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
