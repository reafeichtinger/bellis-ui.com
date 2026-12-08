<div class="doc">
    <x-heading title="Table" level="h1">
        <c-slot:end>
            {{-- daisyUI --}}
            <x-daisy-ui-link link="https://daisyui.com/components/table/" />
            {{-- GitHub --}}
            <x-improve-this-page-link
                link="https://github.com/reafeichtinger/bellis-ui.com/tree/main/resources/views/pages/components/table/table.blade.php" />
        </c-slot:end>
    </x-heading>

    <x-component-api :class-name="Bellis\View\Components\Bellis\Table::class" />

    {{-- Basic example --}}
    <x-heading title="Basic example" />
    <x-code language="blade">
        {{-- blade-formatter-disable --}}
        @verbatim
            @php
                $users = [
                    ['id' => 1, 'name' => 'Rea Feichtinger', 'address' => ['city' => 'London']],
                    ['id' => 2, 'name' => 'Jon Doe', 'address' => ['city' => 'Paris']],
                    ['id' => 3, 'name' => 'Marsha P. Johnson', 'address' => ['city' => 'New York']],
                    ['id' => 4, 'name' => 'Leigh Finke', 'address' => ['city' => 'Saint Paul']],
                    ['id' => 5, 'name' => 'Elliot Page', 'address' => ['city' => 'Halifax']],
                ];
    
                $headers = [
                    ['key' => 'id', 'label' => '#'],
                    ['key' => 'name', 'label' => 'Full Name'],
                    ['key' => 'address.city', 'label' => 'City'], // NOTE: nested attribute
                ];
            @endphp

            {{-- You can use any `$wire.METHOD` in `x-on:row-click` --}}
            <c-table :headers="$headers" :rows="$users" striped x-on:row-click="alert($event.detail.name)" />
        @endverbatim
        {{-- blade-formatter-enable --}}
    </x-code>

    {{-- No headers & no hover --}}
    <x-heading title="No headers & no hover" />
    <x-code language="blade">
        @verbatim
            <c-table :headers="$this->headers" :rows="$this->users" no-headers no-hover />
        @endverbatim
    </x-code>

    {{-- Formatters --}}
    <x-heading title="Formatters">
        <c-slot:subtitle>
            <p>
                The table component includes the basic
                <code class="text-xs">date</code>
                and
                <code class="text-xs">currency</code>
                formatters. You can also use a
                <code class="text-xs">closure</code>
                to make any kind of transformation.

                For more complex scenarios you can use the
                <code class="text-xs">cell slot</code>
                described on the next sections.
            </p>
        </c-slot:subtitle>
    </x-heading>
    <x-code language="blade">
        {{-- blade-formatter-disable --}}
        @verbatim
            @php
                $users = [
                    ['created_at' => now(), 'salary' => 4691.1, 'is_employee' => false],
                    ['created_at' => now(), 'salary' => 3339.74, 'is_employee' => true],
                ];

                $headers = [
                    // It calls PHP Carbon::parse($value)->format($pattern)
                    ['key' => 'created_at', 'label' => 'Date', 'format' => ['date', 'd/m/Y']],

                    // It calls number_format()
                    // The first parameter represents all parameters in order for `number_format()` function
                    // The  second parameter is any string to prepend (optional)
                    ['key' => 'salary', 'label' => 'Salary', 'format' => ['currency', '2,.', 'R$ ']],

                    // A closure that has the current row and field value itself
                    ['key' => 'is_employee', 'label' => 'Employee?','format' => fn($row, $field) => $field ? 'Yes' : 'No'],
                ];
            @endphp

            <c-table :headers="$headers" :rows="$users" />
        @endverbatim
        {{-- blade-formatter-enable --}}
    </x-code>

    {{-- Click to navigate --}}
    <x-heading title="Click to navigate">
        <c-slot:subtitle>
            <p>
                The following
                <code class="text-xs">{tokens}</code>
                will be replaced by actual values <b>on each row</b> based on any
                <code class="text-xs">key</code>
                from
                <code class="text-xs">$headers</code>
                config object. </br></br>

                Some examples:
            <ul class="block list-disc ms-6">
                <li><code class="text-xs">/users/{id}</code></li>
                <li><code class="text-xs">/users/profile/{username}/?&admin=true</code></li>
                <li><code class="text-xs">/users/{id}/?from={city.name}</code></li>
            </ul>
            </p>
        </c-slot:subtitle>
    </x-heading>
    <x-code language="blade">
        {{-- blade-formatter-disable --}}
        @verbatim
            @php
                $users = [
                    ['id' => 1, 'name' => 'Rea Feichtinger', 'address' => ['city' => 'London']],
                    ['id' => 2, 'name' => 'Jon Doe', 'address' => ['city' => 'Paris']],
                    ['id' => 3, 'name' => 'Marsha P. Johnson', 'address' => ['city' => 'New York']],
                ];

                $headers = [
                    ['key' => 'id', 'label' => '#'],
                    ['key' => 'name', 'label' => 'Full Name'],
                    ['key' => 'address.city', 'label' => 'City'],
                ];
            @endphp
            {{-- NOTE: `link` – Check browser url on next page --}}
            <c-table :headers="$headers" :rows="$users" link="/docs/install/?from={id}" />
        @endverbatim
        {{-- blade-formatter-enable --}}
    </x-code>

    <p class="text-sm text-base-content/65">
        The above approach makes puts a
        <code class="text-xs">href</code>
        on each cell. You can disable it for specific columns by setting
        <code class="text-xs">disableLink</code>
        .
    </p>

    <x-code-only language="php">
        {{-- blade-formatter-disable --}}
        @verbatim
            $headers = [
                ...
                ['key' => 'address.city', 'label' => 'City', 'disableLink' => true],
            ];
        @endverbatim
        {{-- blade-formatter-enable --}}
    </x-code-only>

    <p class="text-sm text-base-content/65">
        You can also use the below special notation to link to specific route. Here
        <code class="text-xs">[tokens]</code>
        are replaced instead.
    </p>

    <x-code-only language="blade">
        {{-- blade-formatter-disable --}}
        @verbatim
            <c-table
                :headers="$headers"
                :rows="$users"
                :link="route('users.show', ['id' => '[id]'])" 
            />
        @endverbatim
        {{-- blade-formatter-enable --}}
    </x-code-only>

    {{-- Header classes --}}
    <x-heading title="Header classes">
        <c-slot:subtitle>
            <p>
                Any class set on
                <code class="text-xs">$headers</code>
                will be applied to respective columns. You can also control columns visibility using Tailwind responsive
                breakpoints. Resize this window to see it.
            </p>
        </c-slot:subtitle>
    </x-heading>
    <x-code language="blade">
        {{-- blade-formatter-disable --}}
        @verbatim
            @php
                $users = [
                    ['id' => 1, 'name' => 'Rea Feichtinger', 'address' => ['city' => 'London']],
                    ['id' => 2, 'name' => 'Jon Doe', 'address' => ['city' => 'Paris']],
                    ['id' => 3, 'name' => 'Marsha P. Johnson', 'address' => ['city' => 'New York']],
                ];

                $headers = [
                    ['key' => 'id', 'label' => '#', 'class' => 'bg-error/15 w-1'], // Custom CSS
                    ['key' => 'name', 'label' => 'Full name', 'class' => 'hidden lg:table-cell'], // Responsive hide
                    ['key' => 'address.city', 'label' => 'City', 'hidden' => 'true'], // Force hide
                ];
            @endphp

            <c-table :headers="$headers" :rows="$users" link="/docs/install/?from={id}" />
        @endverbatim
        {{-- blade-formatter-enable --}}
    </x-code>

    {{-- Row and cell decoration --}}
    <x-heading title="Row and cell decoration">
        <c-slot:subtitle>
            <p>
                It is possible to define custom logic to apply background colors, or any class, on rows and/or cells.
                Remember to configure <b>Tailwind sources or safelist</b> to compile css classes you are using.
            </p>
        </c-slot:subtitle>
    </x-heading>
    <x-code language="blade">
        {{-- blade-formatter-disable --}}
        @verbatim
            @php
                $users = [
                    ['id' => 1, 'name' => 'Rea Feichtinger', 'address' => ['city' => 'London'], 'is_admin' => true, 'is_inactive' => false],
                    ['id' => 2, 'name' => 'Jon Doe', 'address' => ['city' => 'Paris'], 'is_admin' => true, 'is_inactive' => true],
                    ['id' => 3, 'name' => 'Marsha P. Johnson', 'address' => ['city' => 'New York'], 'is_admin' => false, 'is_inactive' => false],
                ];

                $headers = [
                    ['key' => 'id', 'label' => '#'], 
                    ['key' => 'name', 'label' => 'Full name'], 
                    ['key' => 'address.city', 'label' => 'City'], 
                ];

                // The `item` will be injected on current loop context.
                // You can apply any logic to define what class will be applied.
                // If more than one condition is `true` the respective classes will be merged.

                $row_decoration = [
                    'bg-warning/20' => fn(array $user) => $user['is_admin'],
                    'text-error' => fn(array $user) => $user['is_admin'] && $user['is_inactive'],
                    'underline font-bold' => fn(array $user) => $user['is_inactive'] // <-- combined classes
                ];
            @endphp

            <c-table :headers="$headers" :rows="$users" :row-decoration="$row_decoration" />
        @endverbatim
        {{-- blade-formatter-enable --}}
    </x-code>

    <p class="text-sm text-base-content/65">
        You can do the same for cells.
    </p>

    <x-code language="blade">
        {{-- blade-formatter-disable --}}
        @verbatim
            @php
                $users = [
                    ['id' => 1, 'name' => 'Rea Feichtinger', 'address' => ['is_available' => true,'city' => 'London'], 'is_admin' => true, 'is_inactive' => false],
                    ['id' => 2, 'name' => 'Jon Doe', 'address' => ['is_available' => false,'city' => 'Paris'], 'is_admin' => true, 'is_inactive' => true],
                    ['id' => 3, 'name' => 'Marsha P. Johnson', 'address' => ['is_available' => false,'city' => 'New York'], 'is_admin' => false, 'is_inactive' => false],
                ];

                $headers = [
                    ['key' => 'id', 'label' => '#'], 
                    ['key' => 'name', 'label' => 'Full name'], 
                    ['key' => 'address.city', 'label' => 'City'], 
                ];

                // Use the same `headers key`.
                // The `item` will be injected on current loop context.
                // You can apply any logic to define what class will be applied.
                // If more than one condition is `true` the respective classes will be merged.

                $cell_decoration = [
                    'address.city' => [
                        'bg-warning/20 underline' => fn(array $user) => !data_get($user, 'address.is_available', false),
                    ],
                    'name' => [
                        'text-warning' => fn(array $user) => $user['is_admin'],
                        'bg-dark-300' => fn(array $user) => $user['is_inactive']
                    ]
                ];
            @endphp

            <c-table :headers="$headers" :rows="$users" :cell-decoration="$cell_decoration" />
        @endverbatim
        {{-- blade-formatter-enable --}}
    </x-code>
</div>
