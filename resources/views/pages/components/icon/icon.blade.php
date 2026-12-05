<div class="doc">
    <x-heading title="Icon" level="h1">
        <c-slot:end>
            {{-- GitHub --}}
            <x-improve-this-page-link
                link="https://github.com/reafeichtinger/bellis-ui.com/tree/main/resources/views/pages/components/icon/icon.blade.php" />
        </c-slot:end>
    </x-heading>

    <x-component-api :class-name="Bellis\View\Components\Bellis\Icon::class" />

    {{-- General --}}
    <x-heading title="General" />
    <x-code language="blade" render-class="flex gap-4 p-8">
        @verbatim
            <c-icon name="mail" />
            <c-icon name="user" />
            <c-icon name="zap" />
        @endverbatim
    </x-code>

    {{-- Icon sets --}}
    <x-heading title="Icon sets" />
    <c-alert icon="badge-info" class="alert-info">
        The default iconset is
        <c-link link="https://lucide.dev/icons/" label="Lucide" external />.
        You can change the default iconset by checking the "Icons" section in the
        <c-link link="/docs/config#Icons" label="Config" />
        docs.
    </c-alert>
    <p>
        Lucide icons work out of the box.
        You can install any additional iconsets from the
        <c-link link="https://blade-ui-kit.com/blade-icons" label="BladeUI-Kit" external />
        and easily use them via the respective prefix.
    </p>
    <x-code-only language="shellscript">
        @verbatim
            composer require owenvoke/blade-fontawesome
        @endverbatim
    </x-code-only>
    <x-code language="blade" render-class="flex gap-4 p-8">
        @verbatim
            <c-icon name="fas.cloud" />
            <c-icon name="far.circle-play" />
            <c-icon name="fab.facebook" />
        @endverbatim
    </x-code>

    {{-- Label & styling --}}
    <x-heading title="Label & styling" />
    <p>The default icon size is <code>w-5 h-5</code>.</p>
    <x-code language="blade" render-class="flex flex-col gap-4 p-8">
        @verbatim
            <c-icon name="mail" label="Messages" />
            <c-icon name="mail" class="w-9 h-9 text-success text-2xl" label="Messages" />
            {{-- class is applied to both, label-class only to label --}}
            <c-icon name="mail" class="text-info underline" label="Messages" label-class="-order-1 ms-4" />
        @endverbatim
    </x-code>

    {{-- Caching --}}
    <x-heading title="Caching" />
    <p>As advised by Laravel documentation it is a good practice to cache your icons in production environments.</p>
    <x-code-only language="shellscript">
        @verbatim
            php artisan icons:cache
        @endverbatim
    </x-code-only>
</div>
