<div class="doc">
    <x-heading title="Signature pad" level="h1">
        <c-slot:end>
            {{-- GitHub --}}
            <x-improve-this-page-link
                link="https://github.com/reafeichtinger/bellis-ui.com/tree/main/resources/views/pages/components/signature-pad/signature-pad.blade.php" />
        </c-slot:end>
    </x-heading>

    <x-component-api :class-name="Bellis\View\Components\Bellis\SignaturePad::class" />

    <c-alert icon="badge-info" class="alert-info">
        This component is a wrapper around
        <c-link link="https://github.com/szimek/signature_pad" label="signature_pad" external class="-me-0.5" />
        , for more details refer to its docs.
    </c-alert>

    {{-- Setup --}}
    <x-heading title="Setup"
        subtitle="You can either import the library from a CDN or install via any npm package manager." />

    <x-heading level="h3" title="CDN" />
    <x-code-only language="html">
        @verbatim
            <script src="https://cdn.jsdelivr.net/npm/signature_pad@latest/dist/signature_pad.umd.min.js"></script>
        @endverbatim
    </x-code-only>

    <x-heading level="h3" title="NPM" />
    <x-code-only language="bash">
        @verbatim
            npm install signature_pad
            # or
            yarn add signature_pad
            # or
            pnpm add signature_pad
        @endverbatim
    </x-code-only>

    <p class="text-sm text-base-content/65">
        Don't forget to load the javascript in your
        <code class="text-xs">app.js</code>
        file!
    </p>

    {{-- Usage --}}
    <x-heading title="Usage"
        subtitle="It just extracts the signature as a base64 string after the end of each stroke." />

    <x-code language="blade">
        @verbatim
            <c-signature-pad wire:model="signature1" />
        @endverbatim
    </x-code>

    <p class="text-sm text-base-content/65">Later you can then display it as an image:</p>

    <x-code language="blade">
        @verbatim
            <img src="{{ $this->signature2 }}" class="bg-gray-300 h-32 rounded-lg object-scale-down" />
        @endverbatim
    </x-code>

    {{-- Default toolbar & more --}}
    <x-heading title="Toolbar & more"
        subtitle="There is a toolbar to undo, redo and clear contents. Additionally you may use any of the normal input options for labels, description, validation..." />

    <x-code language="blade">
        @verbatim
            <c-signature-pad label="Sign here:" description="Your signature is legally requried." height="256"
                info="This component is using the signature_pad package." wire:model="signature3" required toolbar />
        @endverbatim
    </x-code>

    {{-- Custom toolbar / actions --}}
    <x-heading title="Custom toolbar / actions" subtitle="You can also provide your own custom toolbar / actions UI." />

    <x-code language="blade">
        @verbatim
            <c-signature-pad wire:model="signature4" height="192">

                {{-- NOTE: Custom toolbar slot --}}
                <c-slot:toolbar
                    class="absolute right-1 top-1/2 -translate-y-1/2 flex flex-col justify-center items-center gap-1">
                    {{-- NOTE: Undo button uses `undo()` and `undoStack` --}}
                    <c-button x-on:click="undo()" class="btn-sm btn-neutral disabled:bg-neutral" icon="undo-2"
                        icon-class="h-4 w-4" label="Undo" x-bind:disabled="undoStack.length === 0" />
                    {{-- NOTE: Redo button uses `redo()` and `redoStack` --}}
                    <c-button x-on:click="redo()" class="btn-sm btn-neutral disabled:bg-neutral" icon="redo-2"
                        icon-class="h-4 w-4" label="Redo" x-bind:disabled="redoStack.length === 0" />
                    {{-- NOTE: Clear button uses `clear()` --}}
                    <c-button x-on:click="clear()" class="btn-sm btn-neutral disabled:bg-neutral" icon="delete"
                        icon-class="h-4 w-4" label="Clear" x-bind:disabled="instance?.isEmpty()" />
                </c-slot:toolbar>

            </c-signature-pad>
        @endverbatim
    </x-code>

    {{-- Config --}}
    <x-heading title="Config" subtitle="You can pass any of the config values for" />

    <x-code language="blade">
        @verbatim
            <c-signature-pad wire:model="signature5"
                :config="[
                    'dotSize' => 2,
                    'minWidth' => 0.1,
                    'maxWidth' => 4,
                    'throttle' => 24,
                    'minDistance' => 10,
                    'backgroundColor' => 'oklch(26.8% 0.007 34.298)',
                    'penColor' => 'oklch(98.5% 0.001 106.423)',
                    'velocityFilterWeight' => 1.5,
                ]" />
        @endverbatim
    </x-code>

    {{-- Format & quality --}}
    <x-heading title="Format & quality"
        subtitle="You can specify which format the string data should be in. The default is `image/png`. If you use jpeg or webp you can also specify the quality." />

    <x-code language="blade">
        {{-- blade-formatter-disable --}}
        @verbatim
            <c-signature-pad wire:model.live="signature6" height="64"
                {{-- NOTE: `format` and `quality` --}}
                format="image/jpeg" quality="0.75"
                {{-- NOTE: `config.backgroundColor` is required for jpeg --}}
                :config="['backgroundColor' => 'white']"
                {{-- Info shows data string --}}
                :info="$this->signature6" info-icon="file-image" info-class="text-sm text-base-content/65 wrap-anywhere max-w-1/2"
                {{-- Label and description --}}
                label=".jpeg (Quality: 75 %)" description=".jpeg required manually set backgroundColor." 
            />
            <c-button wire:click="downloadSignature('signature6')" label="Download" class="mt-2 mb-4" />

            <c-signature-pad label=".webp (Quality: 75 %)"  wire:model.live="signature7" height="64"
                {{-- NOTE: `format` and `quality` --}}
                format="image/webp" quality="0.75"
                {{-- Info shows data string --}}
                :info="$this->signature7" info-icon="file-image" info-class="text-sm text-base-content/65 wrap-anywhere max-w-1/2"
            />
            <c-button wire:click="downloadSignature('signature7')" label="Download" class="mt-2 mb-4" />

            <c-signature-pad label=".svg"  wire:model.live="signature8" height="64"
                {{-- NOTE: `format` --}}
                :format="[]"
                {{-- Info shows data string --}}
                :info="$this->signature8" info-icon="file-image" info-class="text-sm text-base-content/65 wrap-anywhere max-w-1/2"
            />
            <c-button wire:click="downloadSignature('signature8')" label="Download" class="mt-2 mb-4" />

            <c-signature-pad label=".svg with background"  wire:model.live="signature9" height="64"
                {{-- NOTE: `format` --}}
                :format="['includeBackgroundColor' => true]"
                {{-- Info shows data string --}}
                :info="$this->signature9" info-icon="file-image" info-class="text-sm text-base-content/65 wrap-anywhere max-w-1/2"
            />
            <c-button wire:click="downloadSignature('signature9')" label="Download" class="mt-2 mb-4" />

            <c-signature-pad label=".svg with data url"  wire:model.live="signature10" height="64"
                {{-- NOTE: `format` --}}
                :format="['includeBackgroundColor' => true]"
                {{-- Info shows data string --}}
                :info="$this->signature10" info-icon="file-image" info-class="text-sm text-base-content/65 wrap-anywhere max-w-1/2"
            />
            <c-button wire:click="downloadSignature('signature10')" label="Download" class="mt-2" />

        @endverbatim
        {{-- blade-formatter-enable --}}
    </x-code>

    {{-- Handling and downloading content --}}
    <x-heading title="Handling and downloading content"
        subtitle="You can specify which format the string data should be in. The default is `image/png`. If you use jpeg or webp you can also specify the quality.">
        <c-slot:subtitle>
            <p>
                In order to make it easier to work with the signature-pad data, bellisUI also provides a helper class
                <code class="text-xs">SignatureParser</code>
                which handles all supported formats of the component. This helper has been used for the download buttons
                in the examples above. Here is the code we have used for downloading:
            </p>
        </c-slot:subtitle>
    </x-heading>

    <x-code-only language="php">
        {{-- blade-formatter-disable --}}
        @verbatim
            public function downloadSignature(string $property): mixed
            {
                $parser = new SignatureParser;
                $signature = $parser->parse($this->{$property});

                if ($signature === false) {
                    $this->addError($property, "The signature $property could not be parsed.");

                    return null;
                }

                $this->resetErrorBag($property);

                return $parser->streamDownload($signature, $property);
            }
        @endverbatim
        {{-- blade-formatter-enable --}}
    </x-code-only>

    <p class="text-sm text-base-content/65">
        Here is a list of all available methods:
    <ul class="block list-disc ms-6 text-base-content/65">
        <li>
            <code>parse()</code>: Get an array with the keys
            <code>uri</code>,
            <code>data</code>,
            <code>extension</code> and
            <code>mime</code>.
        </li>
        <li>
            <code>streamDownload()</code>: Return a <code>StreamedResponse</code> of the signature image.
        </li>
        <li>
            <code>getUri()</code>: Get the base64 string of the $dataUri if it's an image and the
            <code>svg</code>
            string if it's an svg.
        </li>
        <li>
            <code>getData()</code>: Get the base64 decoded data of the $dataUri if it's an image and the
            <code>svg</code>
            string if it's an svg.
        </li>
        <li>
            <code>getExtension()</code>: Get the correct extension for the given $dataUri without a leading dot.
        </li>
        <li>
            <code>getMime()</code>: Get the correct mime type for the given $dataUri.
        </li>
    </ul>
    </p>
</div>

@pushonce('bellis')
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@latest/dist/signature_pad.umd.min.js"></script>
@endpushonce
