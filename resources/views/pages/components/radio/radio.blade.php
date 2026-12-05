<div class="doc">
    <x-heading title="Radio" level="h1">
        <c-slot:end>
            {{-- daisyUI --}}
            <x-daisy-ui-link link="https://daisyui.com/components/radio" />
            {{-- GitHub --}}
            <x-improve-this-page-link
                link="https://github.com/reafeichtinger/bellis-ui.com/tree/main/resources/views/pages/components/radio/radio.blade.php" />
        </c-slot:end>
    </x-heading>

    <x-component-api :class-name="Bellis\View\Components\Bellis\Radio::class" />

    <c-alert icon="badge-info" class="alert-info">
        If you want a tab style radio select, checkout the
        <c-link link="/components/group" label="Group" />
        component.
    </c-alert>

    {{-- Default --}}
    <x-heading title="Default" />
    <x-code language="blade" render-class="grid lg:grid-cols-2 gap-4 lg:px-24 pb-4">
        @verbatim
            @php
                $poisons = [
                    ['valueKey' => 'tea', 'labelKey' => 'Tea'],
                    ['valueKey' => 'coffee', 'labelKey' => 'Coffee'],
                    ['valueKey' => 'alcohol', 'labelKey' => 'Alcohol', 'disabled' => true],
                    ['valueKey' => 'tobacco', 'labelKey' => 'Tobacco'],
                ];
            @endphp

            <c-radio :options="$poisons" option-value="valueKey" option-label="labelKey" label="Pick your poison"
                wire:model="poison1" />

            <div>
                <c-radio :options="$poisons" option-value="valueKey" option-label="labelKey" label="Pick your poison"
                    wire:model.live="poison2" inline />
                <p class="mt-4">Current value: <span class="text-secondary">{{ $this->poison2 }}</span></p>
            </div>

        @endverbatim
    </x-code>
</div>
