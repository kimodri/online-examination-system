<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Exam in progress') | Examora</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/examora_favicon_icon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/faculty.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    {{-- Deliberately no sidebar/nav here — exam-taking is meant to be distraction-free.
         Leaving mid-attempt is only possible via the Submit Exam flow. --}}
    <div class="exam-shell">
        @yield('content')
    </div>

    @stack('modals')
    @stack('scripts')
</body>
</html>
