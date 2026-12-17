<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="color-scheme" content="dark light">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @include('partials.theme-init')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <a class="skip-link" href="#main">Lewati ke konten</a>

        @include('partials.navbar')

        <main id="main">
            <div class="page-shell">
                <div class="form-card guest-card">
                    {{ $slot }}
                </div>
            </div>
        </main>

        @include('partials.footer')
    </body>
</html>
