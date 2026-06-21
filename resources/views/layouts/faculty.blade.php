<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Examora') | Examora</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/examora_favicon_icon.svg') }}">
    @vite(['resources/css/faculty.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        @include('partials.faculty-header')

        <div class="app-body">
            @include('partials.faculty-sidebar')

            <main class="main">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('modals')
    @stack('scripts')
</body>
</html>