<div class="doc">
    <x-heading title="Layout" level="h1">
        <c-slot:end>
            {{-- GitHub --}}
            <x-improve-this-page-link
                link="https://github.com/reafeichtinger/bellis-ui.com/tree/main/resources/views/pages/components/layout/layout.blade.php" />
        </c-slot:end>
    </x-heading>

    <x-component-api :class-name="Bellis\View\Components\Bellis\Layout::class" />

    {{-- Slots --}}
    <x-heading title="Slots" />

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach (array_keys($this->layout) as $index)
            <c-toggle wire:model.live="layout.{{ $index }}" :label="$index" />
        @endforeach
    </div>

    <x-code language="blade">
        {{-- blade-formatter-disable --}}
        @verbatim
            <c-layout class="bg-error min-h-80!" container-class="border-(length:--border) border-accent">

                @if (data_get($this->layout, 'top', false))
                    <c-slot:top class="bg-success h-6">Top</c-slot:top>
                @endif

                @if (data_get($this->layout, 'navbar', false))
                    <c-slot:navbar class="bg-info h-12">Navbar</c-slot:navbar>
                @endif

                @if (data_get($this->layout, 'start', false))
                    <c-slot:start class="bg-primary w-6 lg:w-14">Start</c-slot:start>
                @endif

                @if (data_get($this->layout, 'sidebar', false))
                    <c-slot:sidebar class="bg-secondary w-12 lg:w-28">Sidebar</c-slot:sidebar>
                @endif

                {{-- Main content --}}
                Content

                @if (data_get($this->layout, 'sidebar_end', false))
                    <c-slot:sidebar-end class="bg-secondary w-12 lg:w-28">Sidebar end</c-slot:sidebar-end>
                @endif

                @if (data_get($this->layout, 'end', false))
                    <c-slot:end class="bg-primary w-6 lg:w-14">End</c-slot:end>
                @endif

                @if (data_get($this->layout, 'footer', false))
                    <c-slot:footer class="bg-info h-12">Footer</c-slot:footer>
                @endif

                @if (data_get($this->layout, 'bottom', false))
                    <c-slot:bottom class="bg-success h-6">Bottom</c-slot:bottom>
                @endif

            </c-layout>
        @endverbatim
        {{-- blade-formatter-enable --}}
    </x-code>
</div>
