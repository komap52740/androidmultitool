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
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -left-16 top-0 h-72 w-72 rounded-full bg-amber-400/10 blur-3xl"></div>
            <div class="absolute right-0 top-32 h-96 w-96 rounded-full bg-sky-400/10 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-emerald-400/10 blur-3xl"></div>
        </div>

        <div class="section-shell relative z-10 flex min-h-screen items-center py-10">
            <div class="grid w-full gap-8 lg:grid-cols-[.9fr_.78fr]">
                <div class="hidden lg:flex lg:flex-col lg:justify-between">
                    <div>
                        <a href="{{ route('home') }}" class="inline-flex items-center">
                            <x-application-logo class="text-3xl" />
                        </a>

                        <h1 class="mt-10 text-5xl font-extrabold leading-[0.95] text-white">
                            Клиентский кабинет для заказов, оплаты и получения доступа.
                        </h1>

                        <p class="mt-6 max-w-xl text-base leading-8 text-slate-300">
                            После оформления заказа клиент получает отдельную страницу со статусом, реквизитами для оплаты и данными для входа после подтверждения перевода.
                        </p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="panel-soft">
                            <p class="text-sm text-slate-400">Оплата</p>
                            <p class="mt-3 text-xl font-bold text-white">СБП / карта</p>
                        </div>
                        <div class="panel-soft">
                            <p class="text-sm text-slate-400">Выдача</p>
                            <p class="mt-3 text-xl font-bold text-white">На сайте и email</p>
                        </div>
                        <div class="panel-soft">
                            <p class="text-sm text-slate-400">Контроль</p>
                            <p class="mt-3 text-xl font-bold text-white">Через кабинет</p>
                        </div>
                    </div>
                </div>

                <div class="glass-panel overflow-hidden px-6 py-6 sm:px-8 sm:py-8">
                    <div class="mb-8 text-center">
                        <a href="{{ route('home') }}" class="inline-flex items-center justify-center">
                            <x-application-logo class="text-3xl" />
                        </a>
                        <p class="mt-4 text-sm leading-7 text-slate-300">
                            Вход и регистрация для клиентов UnlockRental.
                        </p>
                    </div>

                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
