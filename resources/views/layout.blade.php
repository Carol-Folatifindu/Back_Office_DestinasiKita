<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Destinasi Kita Travel</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <x-navbar></x-navbar>
    <x-sidebar></x-sidebar>
    <div class="p-4 sm:ml-64 mt-14">
        <!-- CONTENT START -->
            @yield('content')
        <!-- CONTENT END -->
    </div>
    @stack('scripts')
</body>
</html>