<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? config('app.name') }}</title>
        <meta name="description" content="{{ $description ?? 'Аренда аккаунтов для сервисных программ. Ручная оплата, выбор срока доступа и выдача после подтверждения платежа.' }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -left-16 top-0 h-72 w-72 rounded-full bg-amber-400/10 blur-3xl"></div>
            <div class="absolute right-0 top-32 h-96 w-96 rounded-full bg-sky-400/10 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-emerald-400/10 blur-3xl"></div>
        </div>

        <div class="relative z-10" x-data="{ mobileMenuOpen: false }">
            <header class="border-b border-white/10 bg-slate-950/70 backdrop-blur-xl">
                <div class="section-shell flex flex-wrap items-center justify-between gap-4 py-4">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <x-application-logo class="text-2xl" />
                    </a>

                    <nav class="hidden items-center gap-6 text-sm font-medium text-slate-300 md:flex">
                        <a href="{{ route('home') }}" class="transition hover:text-white">Главная</a>
                        <a href="{{ route('products.index') }}" class="transition hover:text-white">Каталог</a>
                        <a href="#support" class="transition hover:text-white">Контакты</a>
                    </nav>

                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex cta-secondary">Личный кабинет</a>
                        @else
                            <a href="{{ route('login') }}" class="hidden sm:inline-flex cta-secondary">Вход</a>
                            <a href="{{ route('register') }}" class="hidden sm:inline-flex cta-primary">Регистрация</a>
                        @endauth

                        <button
                            type="button"
                            class="md:hidden cta-secondary px-4"
                            @click="mobileMenuOpen = ! mobileMenuOpen"
                            :aria-expanded="mobileMenuOpen.toString()"
                            aria-controls="public-mobile-menu"
                        >
                            <span x-show="! mobileMenuOpen">Меню</span>
                            <span x-show="mobileMenuOpen" x-cloak>Закрыть</span>
                        </button>
                    </div>
                </div>

                <div
                    id="public-mobile-menu"
                    x-cloak
                    x-show="mobileMenuOpen"
                    x-transition.opacity
                    class="border-t border-white/10 md:hidden"
                >
                    <div class="section-shell grid gap-3 py-4">
                        <a href="{{ route('home') }}" class="mobile-nav-link">Главная</a>
                        <a href="{{ route('products.index') }}" class="mobile-nav-link">Каталог</a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="mobile-nav-link">Личный кабинет</a>
                        @else
                            <a href="{{ route('login') }}" class="mobile-nav-link">Вход</a>
                            <a href="{{ route('register') }}" class="mobile-nav-link">Регистрация</a>
                        @endauth
                        <div class="muted-panel text-sm text-slate-300">
                            <p class="font-semibold text-white">Telegram для чеков</p>
                            <p class="mt-2">{{ $settings->telegram_contact ?? '@unlockrental' }}</p>
                        </div>
                    </div>
                </div>
            </header>

            @if (session('status'))
                <div class="section-shell pt-6">
                    <div class="glass-panel border-emerald-300/20 bg-emerald-400/10 px-5 py-4 text-sm text-emerald-100">
                        {{ session('status') }}
                    </div>
                </div>
            @endif

            <main>
                {{ $slot }}
            </main>

            <footer id="support" class="border-t border-white/10 py-10">
                <div class="section-shell flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <x-application-logo class="text-2xl" />
                        <p class="mt-4 max-w-xl text-sm leading-7 text-slate-400">
                            Аренда аккаунтов для сервисного софта. Оплата принимается переводом, доступ выдаётся после подтверждения платежа.
                        </p>
                        <a href="{{ url('/admin/login') }}" class="mt-4 inline-flex text-sm text-slate-400 transition hover:text-white">
                            Вход для администратора
                        </a>
                    </div>

                    <div class="grid gap-3 text-sm text-slate-300">
                        <p>Telegram для чеков: <span class="font-semibold text-white">{{ $settings->telegram_contact ?? '@unlockrental' }}</span></p>
                        <p>Email поддержки: <span class="font-semibold text-white">{{ $settings->support_email ?? 'support@unlockrental.ru' }}</span></p>
                        <p>Оплата: СБП / карта</p>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
