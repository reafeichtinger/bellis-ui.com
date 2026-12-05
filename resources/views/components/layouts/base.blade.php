<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('/favicon.ico') }}">
    <link rel="mask-icon" href="{{ asset('/favicon.ico') }}" color="#ff2d20">
    {{--  Meta description  --}}
    <meta name="description" content="Gorgeous UI components for Livewire powered by daisyUI and Tailwind">
    {{-- Algolia DocSearch --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@docsearch/css@5/dist/style.css" />
    <script src="https://cdn.jsdelivr.net/npm/@docsearch/js@5/dist/umd/docsearch.js"></script>
    <meta name="algolia-site-verification" content="58482CDD553D5906" />

    @vite(['resources/css/app.css', 'resources/js/app.ts'])
    @stack('bellis-head')
</head>

<body class="min-h-screen font-sans antialiased bg-base-100">

    {{ $slot }}

    <x-scroll-to-top />

    <c-toast position="toast-center toast-bottom bottom-18 lg:bottom-6" />

    @stack('bellis')
    @livewireScriptConfig
</body>

</html>
