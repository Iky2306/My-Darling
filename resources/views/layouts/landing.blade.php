<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <!-- <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo_mydarling1.png') }}"> -->
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo_mydarling1.png') }}">
        <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/logo_mydarling1.png') }}">
        <link rel="icon" type="image/png" sizes="128x128" href="{{ asset('images/logo_mydarling1.png') }}">
        <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/logo_mydarling1.png') }}">
        <!-- <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo_mydarling1.png') }}"> -->
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400..700&display=swap" rel="stylesheet" />
        <script src="https://unpkg.com/feather-icons"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles

        <script>
            if (localStorage.getItem('dark-mode') === 'false' || !('dark-mode' in localStorage)) {
                document.querySelector('html').classList.remove('dark');
                document.querySelector('html').style.colorScheme = 'light';
            } else {
                document.querySelector('html').classList.add('dark');
                document.querySelector('html').style.colorScheme = 'dark';
            }
        </script>
    </head>
    <body class="font-inter antialiased bg-white text-gray-800">
        <main>
            {{ $slot }}
        </main>

        @livewireScriptConfig

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                feather.replace();
            });
        </script>
    </body>
</html>
