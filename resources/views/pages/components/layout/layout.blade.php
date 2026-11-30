<div class="doc">
    <x-heading title="Layout" level="h1">
        <c-slot:end>
            {{-- GitHub --}}
            <c-button icon="github"
                link="https://github.com/reafeichtinger/bellis-ui.com/tree/main/resources/views/pages/components/layout/layout.blade.php"
                class="btn-ghost btn-circle" tooltip="Help us improve this page" external />
        </c-slot:end>
    </x-heading>

    <x-component-api :class-name="Bellis\View\Components\Bellis\Layout::class" />

    {{-- Slots --}}
    <x-heading title="Slots" />
    <x-code language="blade">
        @verbatim
            <c-layout class="bg-error min-h-80!" container-class="border-(length:--border) border-accent">

                <c-slot:top class="bg-success h-6">
                    Top
                </c-slot:top>

                <c-slot:navbar class="bg-info h-12">
                    Navbar
                </c-slot:navbar>

                <c-slot:start class="bg-primary w-14">
                    Start
                </c-slot:start>

                <c-slot:sidebar class="bg-secondary w-28">
                    Sidebar
                </c-slot:sidebar>

                {{-- Main content start --}}
                <div class="bg-accent h-12">
                    Inner navbar
                </div>

                <div class="h-full">Content</div>

                <div class="bg-accent h-12">
                    Inner footer
                </div>
                {{-- Main content end --}}

                <c-slot:sidebar-end class="bg-secondary w-28">
                    Sidebar end
                </c-slot:sidebar-end>

                <c-slot:end class="bg-primary w-14">
                    End
                </c-slot:end>

                <c-slot:footer class="bg-info h-12">
                    Footer
                </c-slot:footer>

                <c-slot:bottom class="bg-success h-6">
                    Bottom
                </c-slot:bottom>

            </c-layout>
        @endverbatim
    </x-code>
</div>
