<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? config('app.name') }}</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>

<body>

    {{-- Navbar --}}
    @livewire('component.navbar')

    {{-- Main Content --}}
    <main class="container-app" style="padding-top:2.5rem; padding-bottom:4rem;">
        {{ $slot }}
    </main>


    @livewireScripts

</body>

</html>
