<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'UnlockRental') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="section-shell flex min-h-screen items-center justify-center py-10">
            <div class="w-full max-w-md">
                <div class="mb-8 text-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center justify-center">
                        <x-application-logo class="text-3xl" />
                    </a>
                    <p class="mt-4 text-sm leading-7 text-slate-300">
                        Личный кабинет клиентов и администраторов UnlockRental.
                    </p>
                </div>

                <div class="glass-panel overflow-hidden px-6 py-6 sm:px-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
