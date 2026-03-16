@php
    $telegramContact = $settings->telegram_contact ?? '@unlockrental';
    $supportEmail = $settings->support_email ?? 'support@unlockrental.ru';
    $paymentLabel = trim(collect([$settings->payment_bank_name, $settings->payment_recipient_name])->filter()->join(' · '));
    $telegramUsername = ltrim($telegramContact, '@');
    $telegramUrl = filled($telegramUsername) ? 'https://t.me/' . $telegramUsername : null;
@endphp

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
            <div class="utility-strip">
                <div class="section-shell flex flex-col gap-3 py-3 text-sm lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-wrap gap-2">
                        <span class="utility-pill">Ручная оплата</span>
                        <span class="utility-pill">Выдача на сайте и email</span>
                        <span class="utility-pill">Слоты по часам, дням и месяцам</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-slate-300">
                        <span>Telegram: <span class="font-semibold text-white">{{ $telegramContact }}</span></span>
                        <span>Email: <span class="font-semibold text-white">{{ $supportEmail }}</span></span>
                    </div>
                </div>
            </div>

            <header class="border-b border-white/10 bg-slate-950/70 backdrop-blur-xl">
                <div class="section-shell flex items-center justify-between gap-4 py-5">
                    <div class="flex items-center gap-8">
                        <a href="{{ route('home') }}" class="flex items-center gap-3">
                            <x-application-logo class="text-2xl" />
                        </a>

                        <nav class="hidden items-center gap-6 text-sm font-medium md:flex">
                            <a href="{{ route('home') }}" @class([
                                'text-white' => request()->routeIs('home'),
                                'text-slate-300 hover:text-white' => ! request()->routeIs('home'),
                            ])>Главная</a>
                            <a href="{{ route('products.index') }}" @class([
                                'text-white' => request()->routeIs('products.*'),
                                'text-slate-300 hover:text-white' => ! request()->routeIs('products.*'),
                            ])>Каталог</a>
                            <a href="#support" class="text-slate-300 hover:text-white">Контакты</a>
                        </nav>
                    </div>

                    <div class="hidden items-center gap-2 xl:flex">
                        <span class="label-chip">СБП / карта</span>
                        @if ($paymentLabel !== '')
                            <span class="label-chip">{{ $paymentLabel }}</span>
                        @endif
                    </div>

                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex cta-secondary">Личный кабинет</a>
                        @else
                            <a href="{{ route('login') }}" class="hidden sm:inline-flex cta-secondary">Вход</a>
                            <a href="{{ route('products.index') }}" class="hidden sm:inline-flex cta-primary">Подобрать доступ</a>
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
                        <a href="{{ route('home') }}" class="mobile-nav-link" @click="mobileMenuOpen = false">Главная</a>
                        <a href="{{ route('products.index') }}" class="mobile-nav-link" @click="mobileMenuOpen = false">Каталог</a>
                        <a href="#support" class="mobile-nav-link" @click="mobileMenuOpen = false">Контакты</a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="mobile-nav-link" @click="mobileMenuOpen = false">Личный кабинет</a>
                        @else
                            <a href="{{ route('login') }}" class="mobile-nav-link" @click="mobileMenuOpen = false">Вход</a>
                            <a href="{{ route('register') }}" class="mobile-nav-link" @click="mobileMenuOpen = false">Регистрация</a>
                        @endauth
                        <div class="muted-panel text-sm text-slate-300">
                            <p class="font-semibold text-white">Куда отправить чек</p>
                            <p class="mt-2">{{ $telegramContact }}</p>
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

            <footer id="support" class="border-t border-white/10 py-12">
                <div class="section-shell grid gap-8 lg:grid-cols-[1.2fr_.8fr_.8fr]">
                    <div>
                        <x-application-logo class="text-2xl" />
                        <p class="mt-4 max-w-xl text-sm leading-7 text-slate-400">
                            UnlockRental используется для выдачи временного доступа к сервисным программам. Оплата выполняется переводом, подтверждение проходит вручную, после чего данные для входа становятся доступны на странице заказа и отправляются на email.
                        </p>

                        <div class="mt-5 flex flex-wrap gap-2">
                            <span class="utility-pill">Без онлайн-кассы</span>
                            <span class="utility-pill">Предзагруженные аккаунты</span>
                            <span class="utility-pill">Подтверждение через Telegram</span>
                        </div>

                        <a href="{{ url('/admin/login') }}" class="mt-5 inline-flex text-sm text-slate-400 hover:text-white">
                            Вход для администратора
                        </a>
                    </div>

                    <div class="panel-soft">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-400">Навигация</p>
                        <div class="mt-5 grid gap-3 text-sm text-slate-300">
                            <a href="{{ route('home') }}" class="hover:text-white">Главная</a>
                            <a href="{{ route('products.index') }}" class="hover:text-white">Каталог программ</a>
                            <a href="#support" class="hover:text-white">Контакты и реквизиты</a>
                            @guest
                                <a href="{{ route('register') }}" class="hover:text-white">Регистрация</a>
                            @endguest
                        </div>
                    </div>

                    <div class="panel-soft">
                        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-slate-400">Поддержка</p>
                        <div class="mt-5 grid gap-3 text-sm text-slate-300">
                            <p>Telegram: <span class="font-semibold text-white">{{ $telegramContact }}</span></p>
                            <p>Email: <span class="font-semibold text-white">{{ $supportEmail }}</span></p>
                            <p>Оплата: <span class="font-semibold text-white">СБП / карта</span></p>
                            @if ($settings->payment_bank_name)
                                <p>Банк: <span class="font-semibold text-white">{{ $settings->payment_bank_name }}</span></p>
                            @endif
                        </div>

                        @if ($telegramUrl)
                            <a href="{{ $telegramUrl }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex cta-secondary">
                                Написать в Telegram
                            </a>
                        @endif
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
