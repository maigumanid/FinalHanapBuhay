<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hanap Buhay')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logogogo.png') }}">

    {{-- Bootstrap CSS (loaded once for all pages) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    {{-- Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Global default: Poppins everywhere --}}
    <style>body { font-family: 'Poppins', sans-serif; }</style>

    {{-- Page / component specific CSS injected here via @push('styles') --}}
    @stack('styles')
</head>
<body style="@yield('body-style', '')">

    @yield('body')

    {{-- Bootstrap JS bundle (loaded once, at bottom) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- App JS (filter dropdown, profile dropdown) --}}
    @vite('resources/js/app.js')

    {{-- Page / component specific scripts injected here via @push('scripts') --}}
    @stack('scripts')

</body>
</html>
