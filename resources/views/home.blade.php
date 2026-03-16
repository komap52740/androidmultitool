<x-public-layout :settings="$settings" title="UnlockRental - аренда сервисных программ">
    <section class="section-shell py-16 lg:py-24">
        <div class="grid gap-10 lg:grid-cols-[1.1fr_.9fr] lg:items-center">
            <div>
                <span class="eyebrow">Ручная оплата • готовые аккаунты</span>
                <h1 class="hero-title mt-6">
                    Доступ к сервисным программам на нужный срок.
                </h1>
                <p class="hero-subtitle mt-6 max-w-2xl">
                    Сервис для мастерских и сервисных центров. Клиент оформляет заказ на сайте, оплачивает его по реквизитам и после подтверждения получает данные для входа на email.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}" class="cta-primary">Открыть каталог</a>
                    <a href="#how-it-works" class="cta-secondary">Как это работает</a>
                </div>

                <div class="mt-10 grid gap-4 sm:grid-cols-3">
                    <div class="stat-card">
                        <p class="text-sm text-slate-400">Форматы аренды</p>
                        <p class="mt-2 text-3xl font-bold">Часы / дни / месяцы</p>
                    </div>
                    <div class="stat-card">
                        <p class="text-sm text-slate-400">Оплата</p>
                        <p class="mt-2 text-3xl font-bold">СБП и карта</p>
                    </div>
                    <div class="stat-card">
                        <p class="text-sm text-slate-400">Выдача</p>
                        <p class="mt-2 text-3xl font-bold">После подтверждения</p>
                    </div>
                </div>
            </div>

            <div class="glass-panel p-8">
                <p class="mono text-sm uppercase tracking-[0.2em] text-amber-200">Что важно</p>
                <div class="mt-6 grid gap-4">
                    <div class="rounded-3xl border border-white/10 bg-slate-900/60 p-5">
                        <p class="text-lg font-semibold">Аккаунты загружаются заранее</p>
                        <p class="mt-2 text-sm leading-7 text-slate-300">По каждому продукту хранится свой пул логинов и паролей. После подтверждения оплаты заказ получает свободный аккаунт из базы.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-slate-900/60 p-5">
                        <p class="text-lg font-semibold">Реквизиты настраиваются в админке</p>
                        <p class="mt-2 text-sm leading-7 text-slate-300">Карта, ФИО, банк, СБП и комментарий к переводу меняются в Filament без ручного редактирования проекта.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-slate-900/60 p-5">
                        <p class="text-lg font-semibold">Проверка доступа через API</p>
                        <p class="mt-2 text-sm leading-7 text-slate-300">Внешняя программа может проверить статус аккаунта и срок действия лицензии через `/api/license/check`.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-shell pb-12">
        <div class="glass-panel p-8">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <span class="eyebrow">Каталог</span>
                    <h2 class="mt-4 text-3xl font-bold">Каталог программ</h2>
                </div>
                <a href="{{ route('products.index') }}" class="cta-secondary">Перейти в каталог</a>
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-3">
                @foreach ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    </section>

    <section id="how-it-works" class="section-shell pb-20">
        <div class="grid gap-6 lg:grid-cols-3">
            <div class="glass-panel p-6">
                <p class="mono text-sm text-amber-200">01</p>
                <h3 class="mt-4 text-2xl font-bold">Заказ</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">Покупатель выбирает программу, срок аренды и оставляет email для получения доступа.</p>
            </div>
            <div class="glass-panel p-6">
                <p class="mono text-sm text-amber-200">02</p>
                <h3 class="mt-4 text-2xl font-bold">Оплата</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">После оформления заказа показываются сумма, реквизиты и Telegram для отправки чека.</p>
            </div>
            <div class="glass-panel p-6">
                <p class="mono text-sm text-amber-200">03</p>
                <h3 class="mt-4 text-2xl font-bold">Выдача</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">После подтверждения платежа данные для входа уходят на email, а заказ получает закреплённый аккаунт.</p>
            </div>
        </div>
    </section>
</x-public-layout>
