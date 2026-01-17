<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', config('app.name'))</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- VITE + TAILWIND --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @yield('meta')
</head>

<body>

    {{-- HEADER --}}
    @includeIf('components.header')

    {{-- MAIN CONTENT --}}
    <main>
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @includeIf('components.footer')

</body>
</html>
