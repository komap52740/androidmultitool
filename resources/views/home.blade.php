@php
    $slotCount = $products->sum(fn ($product) => $product->orderedSlots()->count());
    $prices = $products->map(fn ($product) => $product->lowestPrice())->filter();
    $fromPrice = $prices->min();
@endphp

<x-public-layout :settings="$settings" title="UnlockRental - аренда сервисных программ">
    <section class="section-shell py-16 lg:py-24">
        <div class="grid gap-10 lg:grid-cols-[1.08fr_.92fr] lg:items-center">
            <div>
                <span class="eyebrow">Для сервисных центров и мастерских</span>
                <h1 class="hero-title mt-6">
                    Временный доступ к сервисному софту без кассы, подписок и ручной выдачи логинов.
                </h1>
                <p class="hero-subtitle mt-6 max-w-2xl">
                    Клиент выбирает программу и срок, оплачивает переводом по реквизитам и после подтверждения получает данные для входа на странице заказа и по email. Администратор может выдать аккаунт автоматически из базы или назначить его вручную.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}" class="cta-primary">Перейти в каталог</a>
                    <a href="#process" class="cta-secondary">Как проходит заказ</a>
                </div>

                <div class="mt-10 grid gap-4 sm:grid-cols-3">
                    <div class="stat-card">
                        <p class="text-sm text-slate-400">Доступные позиции</p>
                        <p class="stat-card-value">{{ $products->count() }}</p>
                        <p class="mt-2 text-sm text-slate-300">готовых программ в каталоге</p>
                    </div>
                    <div class="stat-card">
                        <p class="text-sm text-slate-400">Варианты срока</p>
                        <p class="stat-card-value">{{ $slotCount }}</p>
                        <p class="mt-2 text-sm text-slate-300">слотов аренды по часам, дням и месяцам</p>
                    </div>
                    <div class="stat-card">
                        <p class="text-sm text-slate-400">Стартовая цена</p>
                        <p class="stat-card-value">{{ $fromPrice ? number_format($fromPrice, 0, ',', ' ') : '0' }} RUB</p>
                        <p class="mt-2 text-sm text-slate-300">итоговая сумма зависит от выбранного срока</p>
                    </div>
                </div>
            </div>

            <div class="hero-console">
                <div class="border-b border-white/10 px-6 py-5">
                    <p class="console-kicker">Схема работы</p>
                    <h2 class="mt-3 text-2xl font-bold">Заказ без эквайринга и без ожидания ответа менеджера</h2>
                </div>

                <div class="grid gap-px bg-white/10 sm:grid-cols-2">
                    <div class="bg-slate-950/80 p-6">
                        <p class="text-sm text-slate-400">Оплата</p>
                        <p class="mt-3 text-3xl font-extrabold text-white">СБП / карта</p>
                        <p class="mt-2 text-sm leading-7 text-slate-300">Реквизиты выводятся сразу после оформления заказа.</p>
                    </div>
                    <div class="bg-slate-950/80 p-6">
                        <p class="text-sm text-slate-400">Выдача</p>
                        <p class="mt-3 text-3xl font-extrabold text-white">На сайте и email</p>
                        <p class="mt-2 text-sm leading-7 text-slate-300">Данные для входа появляются на странице заказа после подтверждения оплаты.</p>
                    </div>
                </div>

                <div class="px-6 py-6">
                    <div class="grid gap-3">
                        <div class="order-stage order-stage-complete">
                            <div class="order-stage-index">01</div>
                            <div>
                                <p class="text-base font-semibold text-white">Выбор программы и срока</p>
                                <p class="mt-1 text-sm leading-7 text-slate-300">В карточке товара сразу видны варианты аренды и итоговая стоимость.</p>
                            </div>
                        </div>
                        <div class="order-stage order-stage-active">
                            <div class="order-stage-index">02</div>
                            <div>
                                <p class="text-base font-semibold text-white">Перевод по реквизитам</p>
                                <p class="mt-1 text-sm leading-7 text-slate-300">Клиент оплачивает заказ и отправляет чек в Telegram.</p>
                            </div>
                        </div>
                        <div class="order-stage">
                            <div class="order-stage-index">03</div>
                            <div>
                                <p class="text-base font-semibold text-white">Назначение аккаунта</p>
                                <p class="mt-1 text-sm leading-7 text-slate-300">После подтверждения система привязывает свободный аккаунт или администратор выбирает его вручную.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 rounded-[1.75rem] border border-white/10 bg-slate-900/70 p-5">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm text-slate-400">Популярные позиции</p>
                                <p class="mt-2 text-lg font-semibold text-white">Актуальные продукты из каталога</p>
                            </div>
                            <a href="{{ route('products.index') }}" class="ghost-link">Открыть все</a>
                        </div>

                        <div class="mt-4 grid gap-3">
                            @foreach ($products->take(3) as $product)
                                <div class="flex items-center justify-between gap-3 rounded-2xl border border-white/10 bg-white/[0.03] px-4 py-3">
                                    <div>
                                        <p class="font-semibold text-white">{{ $product->name }}</p>
                                        <p class="mt-1 text-sm text-slate-400">{{ $product->orderedSlots()->count() }} вариантов срока</p>
                                    </div>
                                    <p class="mono text-sm text-amber-100">
                                        от {{ number_format($product->lowestPrice(), 0, ',', ' ') }} RUB
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-shell pb-14">
        <div class="info-grid">
            <div class="info-card">
                <p class="mono text-xs uppercase tracking-[0.22em] text-slate-400">Управление</p>
                <h2 class="mt-3 text-xl font-bold">Реквизиты меняются в админке</h2>
                <p class="mt-3 text-sm leading-7 text-slate-300">Карта, СБП, банк, ФИО получателя и комментарий к переводу редактируются без правки проекта.</p>
            </div>
            <div class="info-card">
                <p class="mono text-xs uppercase tracking-[0.22em] text-slate-400">Аккаунты</p>
                <h2 class="mt-3 text-xl font-bold">Пул доступов хранится в базе</h2>
                <p class="mt-3 text-sm leading-7 text-slate-300">Аккаунты можно импортировать CSV-файлом и закреплять за заказом автоматически или вручную.</p>
            </div>
            <div class="info-card">
                <p class="mono text-xs uppercase tracking-[0.22em] text-slate-400">Контроль</p>
                <h2 class="mt-3 text-xl font-bold">Страница заказа работает как кабинет</h2>
                <p class="mt-3 text-sm leading-7 text-slate-300">Клиент видит сумму, реквизиты, статус подтверждения и получает логин с паролем прямо на сайте.</p>
            </div>
            <div class="info-card">
                <p class="mono text-xs uppercase tracking-[0.22em] text-slate-400">Интеграция</p>
                <h2 class="mt-3 text-xl font-bold">Проверка лицензии через API</h2>
                <p class="mt-3 text-sm leading-7 text-slate-300">Desktop-приложение может проверить активность аккаунта и срок действия доступа через публичный API.</p>
            </div>
        </div>
    </section>

    <section class="section-shell pb-14">
        <div class="glass-panel p-8 lg:p-10">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <span class="eyebrow">Каталог</span>
                    <h2 class="section-title mt-4">Готовые программы для аренды</h2>
                    <p class="section-copy">
                        Для каждой позиции доступны свои слоты. Стоимость, срок действия и сценарий выдачи видны до оформления заказа.
                    </p>
                </div>
                <a href="{{ route('products.index') }}" class="cta-secondary">Открыть каталог</a>
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-3">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    <section id="process" class="section-shell pb-20">
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="glass-panel p-6">
                <p class="mono text-sm text-amber-200">01</p>
                <h3 class="mt-4 text-2xl font-bold">Оформление заказа</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">Покупатель выбирает программу, слот аренды и оставляет email для выдачи доступа.</p>
            </div>
            <div class="glass-panel p-6">
                <p class="mono text-sm text-amber-200">02</p>
                <h3 class="mt-4 text-2xl font-bold">Оплата и отправка чека</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">После создания заказа система показывает сумму, реквизиты и Telegram для подтверждения перевода.</p>
            </div>
            <div class="glass-panel p-6">
                <p class="mono text-sm text-amber-200">03</p>
                <h3 class="mt-4 text-2xl font-bold">Выдача доступа</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">После подтверждения платежа логин и пароль становятся доступны на странице заказа и отправляются на email.</p>
            </div>
        </div>
    </section>
</x-public-layout>
