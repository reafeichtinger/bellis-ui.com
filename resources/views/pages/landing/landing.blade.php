<c-layout class="max-w-screen">
    <c-slot:top>
        {{-- Alert --}}
        <c-alert icon="megaphone" class="alert-error alert-soft rounded-none" wire:transition.navigate="alert"
            title="This project is currently in alpha. Expect regular breaking changes until v1.0.0 is released." />
    </c-slot:top>

    <c-slot:navbar class="sticky top-0 z-10"><x-navbar /></c-slot:navbar>

    <div wire:transition.navigate="content" class="flex-1 px-3 py-8 lg:p-12">
        {{-- Hero --}}
        <div class="max-w-340 mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-24 space-y-8">

            {{-- Announcement Banner --}}
            <div class="flex justify-center">
                <c-button icon="fab.github" link="https://github.com/reafeichtinger/bellis-ui"
                    class="btn-ghost border border-base-content/75 text-base-content/75" external>
                    Check us on GitHub
                    <livewire:components.github-stars lazy class="badge-neutral!" />
                </c-button>
            </div>

            {{-- Title --}}
            <div class="max-w-3xl text-center mx-auto">
                <h1 class="block font-medium text-4xl! sm:text-5xl! md:text-6xl! lg:text-7xl!">
                    The addition that you have been waiting for
                </h1>
            </div>

            {{-- Subtitle --}}
            <div class="max-w-3xl text-center mx-auto">
                <p class="text-lg text-base-content/75">
                    bellisUI is an extension for the TALL-Stack. It features beautiful and powerful components
                    as well
                    as a load of helpers that make developing complex applications a breeze.
                </p>
            </div>

            {{-- Buttons --}}
            <div class="flex flex-col space-y-2 sm:flex-row sm:space-y-0 sm:space-x-3 items-center justify-center">
                <c-button link="/components" label="Explore components" icon="" class="btn-default" />
                <div class="aura aura-gold aura-sm group">
                    <c-button link="/docs" label="Get started" icon-right="arrow-big-right-dash" class="btn-primary"
                        icon-class="transition group-hover:translate-x-1" />
                </div>
            </div>

            {{-- Technologies --}}
            <div class="flex flex-wrap gap-5 justify-center items-center my-10">
                <c-link link="https://laravel.com/php" class="tooltip tooltip-bottom" data-tip="Laravel" external>
                    <img src="/svg/laravel.svg" class="object-contain w-10 h-10 sm:w-14 sm:h-14" />
                </c-link>
                <c-link link="https://livewire.laravel.com/" class="tooltip tooltip-bottom" data-tip="Livewire"
                    external>
                    <img src="/svg/livewire.svg" class="object-contain w-10 h-10 sm:w-14 sm:h-14" />
                </c-link>
                <c-link link="https://alpinejs.dev/" class="tooltip tooltip-bottom" data-tip="AlpineJS" external>
                    <img src="/svg/alpinejs.svg" class="object-contain w-10 h-10 sm:w-14 sm:h-14" />
                </c-link>
                <c-link link="https://tailwindcss.com/" class="tooltip tooltip-bottom" data-tip="TailwindCSS" external>
                    <img src="/svg/tailwindcss.svg" class="object-contain w-10 h-10 sm:w-14 sm:h-14" />
                </c-link>
                <c-link link="https://daisyui.com/" class="tooltip tooltip-bottom" data-tip="DaisyUI" external>
                    <img src="/svg/daisyui.svg" class="object-contain w-10 h-10 sm:w-14 sm:h-14" />
                </c-link>
            </div>
        </div>

        {{-- TODO: Showcase components --}}
        <c-card class="flex items-center justify-center bg-base-200/50 text-base-content/50 shadow">
            <c-icon name="calendar-clock" class="h-8 w-8" />
            <span class="ms-2 text-lg">Showcase coming soon...</span>
        </c-card>
    </div>

    <c-slot:footer><x-footer /></c-slot:footer>

    {{-- Dock --}}
    <x-dock :show-menu="false" />
</c-layout>
