<div class="doc">
    <x-heading title="Input password" level="h1">
        <c-slot:end>
            {{-- daisyUI --}}
            <x-daisy-ui-link link="https://daisyui.com/components/input/" />
            {{-- GitHub --}}
            <x-improve-this-page-link
                link="https://github.com/reafeichtinger/bellis-ui.com/tree/main/resources/views/pages/components/input-password/input-password.blade.php" />
        </c-slot:end>
    </x-heading>

    <x-component-api :class-name="Bellis\View\Components\Bellis\InputPassword::class" />

    <c-alert icon="badge-info" class="alert-info">
        For more information about available options check the
        <c-link link="/components/input" label="Input" />
        component.
    </c-alert>

    {{-- Default --}}
    <x-heading title="Default" />
    <x-code language="blade" render-class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        @verbatim
            <c-input-password label="Using password component" wire:model="value" />
            <c-input-password label="Password end" wire:model="value" password-end />
            <c-input-password label="Custom icons" wire:model="value" hidden-icon="lock" visible-icon="lock-open" />
            <c-input type="password" label="Using input component" wire:model="value" />
        @endverbatim
    </x-code>
</div>
