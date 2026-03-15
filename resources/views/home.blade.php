<x-public-layout :settings="$settings" title="UnlockRental - аренда сервисных программ">
    <section class="section-shell py-16 lg:py-24">
        <div class="grid gap-10 lg:grid-cols-[1.1fr_.9fr] lg:items-center">
            <div>
                <span class="eyebrow">Ручная оплата • готовый пул аккаунтов</span>
                <h1 class="hero-title mt-6">
                    Аренда аккаунтов для сервисных программ по ремонту телефонов.
                </h1>
                <p class="hero-subtitle mt-6 max-w-2xl">
                    UnlockRental рассчитан на мастерские и сервисные центры, которым нужен доступ к профильному ПО на ограниченный срок. Заказ оформляется на сайте, оплата принимается переводом по реквизитам, после подтверждения система закрепляет за заказом свободный аккаунт.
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
                        <p class="mt-2 text-3xl font-bold">После подтверждения</p>
                    </div>
                </div>
            </div>

            <div class="glass-panel p-8">
                <p class="mono text-sm uppercase tracking-[0.2em] text-amber-200">Как устроена работа</p>
                <div class="mt-6 grid gap-4">
                    <div class="rounded-3xl border border-white/10 bg-slate-900/60 p-5">
                        <p class="text-lg font-semibold">Аккаунты хранятся в базе заранее</p>
                        <p class="mt-2 text-sm leading-7 text-slate-300">Администратор заранее загружает логины и пароли по каждому продукту. После подтверждения заказа система назначает первый свободный аккаунт.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-slate-900/60 p-5">
                        <p class="text-lg font-semibold">Реквизиты меняются в админке</p>
                        <p class="mt-2 text-sm leading-7 text-slate-300">Номер карты, ФИО, банк, СБП и комментарий к переводу редактируются через Filament, без правок в коде.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-slate-900/60 p-5">
                        <p class="text-lg font-semibold">Есть API для проверки доступа</p>
                        <p class="mt-2 text-sm leading-7 text-slate-300">Внешнее приложение может проверить активность аккаунта через `/api/license/check` и получить срок действия лицензии.</p>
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
                    <h2 class="mt-4 text-3xl font-bold">Основные позиции</h2>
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
                <h3 class="mt-4 text-2xl font-bold">Оформление заказа</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">Клиент выбирает продукт, период доступа и оставляет контактный email.</p>
            </div>
            <div class="glass-panel p-6">
                <p class="mono text-sm text-amber-200">02</p>
                <h3 class="mt-4 text-2xl font-bold">Оплата по реквизитам</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">После создания заказа отображаются сумма, реквизиты и контакт Telegram для отправки чека.</p>
            </div>
            <div class="glass-panel p-6">
                <p class="mono text-sm text-amber-200">03</p>
                <h3 class="mt-4 text-2xl font-bold">Выдача доступа</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">После подтверждения оплаты заказ получает свободный аккаунт, а данные для входа отправляются на email покупателя.</p>
            </div>
        </div>
    </section>
</x-public-layout>
