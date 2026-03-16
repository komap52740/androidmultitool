@php
    $slotCount = $products->sum(fn ($product) => $product->orderedSlots()->count());
    $prices = $products->map(fn ($product) => $product->lowestPrice())->filter();
    $fromPrice = $prices->min();
@endphp

<x-public-layout :settings="$settings" title="UnlockRental - аренда сервисных программ">
    <section class="section-shell py-16 lg:py-24">
        <div class="grid gap-10 lg:grid-cols-[1.08fr_.92fr] lg:items-center">
            <div>
                <span class="eyebrow">Аренда для мастерских и сервисных центров</span>
                <h1 class="hero-title mt-6">
                    Сервисные программы для ремонта телефонов на нужный срок.
                </h1>
                <p class="hero-subtitle mt-6 max-w-2xl">
                    Выбираете программу и срок, оплачиваете переводом, загружаете чек на сайте и получаете доступ. Логин и пароль появятся на странице заказа и придут на почту.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}" class="cta-primary">Перейти в каталог</a>
                    <a href="#process" class="cta-secondary">Как это работает</a>
                </div>

                <div class="mt-10 grid gap-4 sm:grid-cols-3">
                    <div class="stat-card">
                        <p class="text-sm text-slate-400">Программ в каталоге</p>
                        <p class="stat-card-value">{{ $products->count() }}</p>
                        <p class="mt-2 text-sm text-slate-300">актуальных позиций для аренды</p>
                    </div>
                    <div class="stat-card">
                        <p class="text-sm text-slate-400">Вариантов аренды</p>
                        <p class="stat-card-value">{{ $slotCount }}</p>
                        <p class="mt-2 text-sm text-slate-300">можно взять на часы, дни или месяц</p>
                    </div>
                    <div class="stat-card">
                        <p class="text-sm text-slate-400">Цена от</p>
                        <p class="stat-card-value">{{ $fromPrice ? number_format($fromPrice, 0, ',', ' ') : '0' }} RUB</p>
                        <p class="mt-2 text-sm text-slate-300">итоговая сумма зависит от выбранного срока</p>
                    </div>
                </div>
            </div>

            <div class="hero-console">
                <div class="border-b border-white/10 px-6 py-5">
                    <p class="console-kicker">Как это работает</p>
                    <h2 class="mt-3 text-2xl font-bold">Покупка без лишних шагов</h2>
                </div>

                <div class="grid gap-px bg-white/10 sm:grid-cols-2">
                    <div class="bg-slate-950/80 p-6">
                        <p class="text-sm text-slate-400">Оплата</p>
                        <p class="mt-3 text-3xl font-extrabold text-white">СБП / карта</p>
                        <p class="mt-2 text-sm leading-7 text-slate-300">Сумма и реквизиты появляются сразу после оформления заказа.</p>
                    </div>
                    <div class="bg-slate-950/80 p-6">
                        <p class="text-sm text-slate-400">Выдача</p>
                        <p class="mt-3 text-3xl font-extrabold text-white">На сайте и на почту</p>
                        <p class="mt-2 text-sm leading-7 text-slate-300">Доступ открывается на сайте и приходит на почту.</p>
                    </div>
                </div>

                <div class="px-6 py-6">
                    <div class="grid gap-3">
                        <div class="order-stage order-stage-complete">
                            <div class="order-stage-index">01</div>
                            <div>
                                <p class="text-base font-semibold text-white">Выбор программы</p>
                                <p class="mt-1 text-sm leading-7 text-slate-300">Сразу видно сроки аренды и стоимость каждого варианта.</p>
                            </div>
                        </div>
                        <div class="order-stage order-stage-active">
                            <div class="order-stage-index">02</div>
                            <div>
                                <p class="text-base font-semibold text-white">Оплата и чек</p>
                                <p class="mt-1 text-sm leading-7 text-slate-300">После перевода остаётся загрузить чек на странице заказа.</p>
                            </div>
                        </div>
                        <div class="order-stage">
                            <div class="order-stage-index">03</div>
                            <div>
                                <p class="text-base font-semibold text-white">Получение доступа</p>
                                <p class="mt-1 text-sm leading-7 text-slate-300">Как только оплату подтвердят, логин и пароль появятся на странице заказа и придут на почту.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 rounded-[1.75rem] border border-white/10 bg-slate-900/70 p-5">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm text-slate-400">Популярные программы</p>
                                <p class="mt-2 text-lg font-semibold text-white">Что чаще всего берут</p>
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
                <p class="mono text-xs uppercase tracking-[0.22em] text-slate-400">Оплата</p>
                <h2 class="mt-3 text-xl font-bold">Сразу видно, куда переводить</h2>
                <p class="mt-3 text-sm leading-7 text-slate-300">После заказа на странице будут сумма, карта, СБП и всё, что нужно для оплаты.</p>
            </div>
            <div class="info-card">
                <p class="mono text-xs uppercase tracking-[0.22em] text-slate-400">Удобно</p>
                <h2 class="mt-3 text-xl font-bold">Всё по заказу в одном месте</h2>
                <p class="mt-3 text-sm leading-7 text-slate-300">На одной странице собраны сумма, реквизиты, статус и данные для входа.</p>
            </div>
            <div class="info-card">
                <p class="mono text-xs uppercase tracking-[0.22em] text-slate-400">Почта</p>
                <h2 class="mt-3 text-xl font-bold">Доступ придёт и на почту</h2>
                <p class="mt-3 text-sm leading-7 text-slate-300">Даже если вы закрыли страницу заказа, логин и пароль придут на указанный адрес.</p>
            </div>
            <div class="info-card">
                <p class="mono text-xs uppercase tracking-[0.22em] text-slate-400">Сроки</p>
                <h2 class="mt-3 text-xl font-bold">Можно взять на пару часов или дольше</h2>
                <p class="mt-3 text-sm leading-7 text-slate-300">В каталоге есть короткие и длинные варианты аренды, чтобы брать только на нужное время.</p>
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
                        У каждой программы свои сроки и цена. Можно быстро сравнить варианты и выбрать подходящий.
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
                <p class="mt-3 text-sm leading-7 text-slate-300">Выбираете программу, срок и указываете почту, на которую придут данные для входа.</p>
            </div>
            <div class="glass-panel p-6">
                <p class="mono text-sm text-amber-200">02</p>
                <h3 class="mt-4 text-2xl font-bold">Оплата и отправка чека</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">После заказа вы увидите сумму, реквизиты и сможете сразу загрузить чек на странице заказа.</p>
            </div>
            <div class="glass-panel p-6">
                <p class="mono text-sm text-amber-200">03</p>
                <h3 class="mt-4 text-2xl font-bold">Выдача доступа</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">После подтверждения оплаты логин и пароль сразу появятся на странице заказа и придут на почту.</p>
            </div>
        </div>
    </section>
</x-public-layout>
