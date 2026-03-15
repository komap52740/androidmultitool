<x-public-layout :settings="$settings" title="UnlockRental - аренда сервисных программ">
    <section class="section-shell py-16 lg:py-24">
        <div class="grid gap-10 lg:grid-cols-[1.1fr_.9fr] lg:items-center">
            <div>
                <span class="eyebrow">Ручная оплата • предзагруженные аккаунты</span>
                <h1 class="hero-title mt-6">
                    Аренда сервисных программ для ремонта телефонов без автоплатежей и ожидания менеджера.
                </h1>
                <p class="hero-subtitle mt-6 max-w-2xl">
                    UnlockRental помогает сервисным центрам быстро выдавать временный доступ к программам вроде UnlockTool, FRP Samsung и DFT Pro. Клиент создаёт заказ, оплачивает переводом по реквизитам и после подтверждения мгновенно получает готовый аккаунт на email.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}" class="cta-primary">Открыть каталог</a>
                    <a href="#how-it-works" class="cta-secondary">Как это работает</a>
                </div>

                <div class="mt-10 grid gap-4 sm:grid-cols-3">
                    <div class="stat-card">
                        <p class="text-sm text-slate-400">Форматы аренды</p>
                        <p class="mt-2 text-3xl font-bold">6ч / 24ч / 7д / 30д</p>
                    </div>
                    <div class="stat-card">
                        <p class="text-sm text-slate-400">Оплата</p>
                        <p class="mt-2 text-3xl font-bold">СБП и карта</p>
                    </div>
                    <div class="stat-card">
                        <p class="text-sm text-slate-400">Выдача</p>
                        <p class="mt-2 text-3xl font-bold">Автоматически</p>
                    </div>
                </div>
            </div>

            <div class="glass-panel p-8">
                <p class="mono text-sm uppercase tracking-[0.2em] text-amber-200">Почему сервисным центрам удобно</p>
                <div class="mt-6 grid gap-4">
                    <div class="rounded-3xl border border-white/10 bg-slate-900/60 p-5">
                        <p class="text-lg font-semibold">Предзагруженный пул аккаунтов</p>
                        <p class="mt-2 text-sm leading-7 text-slate-300">Администратор заранее загружает аккаунты в базу, поэтому после подтверждения оплаты выдача происходит без ручного поиска логина и пароля.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-slate-900/60 p-5">
                        <p class="text-lg font-semibold">Полный контроль над реквизитами</p>
                        <p class="mt-2 text-sm leading-7 text-slate-300">Карта, ФИО, банк, СБП и комментарий к переводу редактируются в админке Filament без правки кода.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-slate-900/60 p-5">
                        <p class="text-lg font-semibold">Проверка лицензии по API</p>
                        <p class="mt-2 text-sm leading-7 text-slate-300">Desktop-программа может проверить активность аккаунта через `/api/license/check` и узнать срок действия доступа.</p>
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
                    <h2 class="mt-4 text-3xl font-bold">Популярные программы</h2>
                </div>
                <a href="{{ route('products.index') }}" class="cta-secondary">Смотреть все продукты</a>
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
                <h3 class="mt-4 text-2xl font-bold">Клиент создаёт заказ</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">На странице товара покупатель выбирает период аренды и оставляет имя с email.</p>
            </div>
            <div class="glass-panel p-6">
                <p class="mono text-sm text-amber-200">02</p>
                <h3 class="mt-4 text-2xl font-bold">Оплачивает вручную</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">После создания заказа система показывает сумму, реквизиты и инструкцию отправить чек в Telegram.</p>
            </div>
            <div class="glass-panel p-6">
                <p class="mono text-sm text-amber-200">03</p>
                <h3 class="mt-4 text-2xl font-bold">Получает доступ</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">Админ нажимает одну кнопку в Filament, и покупателю сразу уходит email с логином, паролем и сроком действия.</p>
            </div>
        </div>
    </section>
</x-public-layout>
