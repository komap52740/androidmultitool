@php
    $screenshots = $product->screenshotUrls();
    $slotCount = $product->orderedSlots()->count();
@endphp

<x-public-layout :settings="$settings" :title="$product->name . ' - UnlockRental'">
    <section
        class="section-shell py-12"
        x-data="{ activeImage: @js($product->primaryScreenshotUrl()) }"
    >
        <a href="{{ route('products.index') }}" class="ghost-link">
            <span>←</span>
            Назад к каталогу
        </a>

        <div class="mt-8 grid gap-8 lg:grid-cols-[1.02fr_.98fr]">
            <div class="space-y-6">
                <div class="glass-panel overflow-hidden">
                    <div class="relative aspect-[16/10] overflow-hidden border-b border-white/10">
                        <img
                            :src="activeImage"
                            src="{{ $product->primaryScreenshotUrl() }}"
                            alt="{{ $product->name }}"
                            class="h-full w-full object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-6">
                            <span class="label-chip-strong">Скриншот продукта</span>
                        </div>
                    </div>

                    @if (count($screenshots) > 1)
                        <div class="grid grid-cols-2 gap-3 border-b border-white/10 p-4 sm:grid-cols-4">
                            @foreach ($screenshots as $url)
                                <button
                                    type="button"
                                    class="overflow-hidden rounded-2xl border border-white/10 transition hover:border-white/20"
                                    @click="activeImage = @js($url)"
                                >
                                    <img src="{{ $url }}" alt="{{ $product->name }}" class="h-24 w-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif

                    <div class="p-6 lg:p-8">
                        <div class="flex flex-wrap gap-2">
                            <span class="utility-pill">{{ $slotCount }} вариантов срока</span>
                            <span class="utility-pill">Ручная оплата</span>
                            <span class="utility-pill">Данные на сайте и email</span>
                        </div>

                        <div class="prose prose-invert mt-6 max-w-none prose-p:text-slate-300 prose-li:text-slate-300 prose-strong:text-white">
                            {!! $product->description !!}
                        </div>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="panel-soft">
                        <p class="text-sm text-slate-400">Стоимость</p>
                        <p class="mt-3 text-2xl font-extrabold text-white">от {{ number_format($product->lowestPrice(), 0, ',', ' ') }} RUB</p>
                    </div>
                    <div class="panel-soft">
                        <p class="text-sm text-slate-400">Подтверждение</p>
                        <p class="mt-3 text-2xl font-extrabold text-white">Через Telegram</p>
                    </div>
                    <div class="panel-soft">
                        <p class="text-sm text-slate-400">Выдача</p>
                        <p class="mt-3 text-2xl font-extrabold text-white">После оплаты</p>
                    </div>
                </div>
            </div>

            <div class="space-y-6 sticky-panel">
                <div class="glass-panel p-7">
                    <span class="eyebrow">Карточка продукта</span>
                    <h1 class="mt-4 text-4xl font-extrabold">{{ $product->name }}</h1>
                    <p class="mt-4 text-base leading-8 text-slate-300">{{ $product->short_description }}</p>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <span class="label-chip">Чек в Telegram</span>
                        <span class="label-chip">Назначение аккаунта после подтверждения</span>
                    </div>

                    <div class="mt-6 summary-stack">
                        <div class="summary-row">
                            <span class="summary-label">Минимальная стоимость</span>
                            <span class="summary-value">от {{ number_format($product->lowestPrice(), 0, ',', ' ') }} RUB</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Сроки аренды</span>
                            <span class="summary-value">{{ $slotCount }} вариантов</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Куда отправить чек</span>
                            <span class="summary-value">{{ $settings->telegram_contact ?: '@unlockrental' }}</span>
                        </div>
                    </div>
                </div>

                <div class="glass-panel p-7">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm text-slate-400">Доступные слоты</p>
                            <h2 class="mt-2 text-2xl font-bold">Выберите подходящий срок</h2>
                        </div>
                    </div>

                    <div class="mt-6 grid gap-4">
                        @foreach ($product->orderedSlots() as $slot)
                            <div class="choice-card">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <p class="mono text-xs uppercase tracking-[0.22em] text-slate-400">Слот аренды</p>
                                        <h3 class="mt-2 text-2xl font-bold">{{ $slot->label() }}</h3>
                                        <p class="mt-2 text-sm leading-7 text-slate-300">
                                            После подтверждения перевода доступ появится на странице заказа и будет отправлен на email.
                                        </p>
                                    </div>

                                    <div class="text-left sm:text-right">
                                        <p class="text-3xl font-extrabold text-white">{{ number_format($slot->price, 0, ',', ' ') }} RUB</p>
                                        <a href="{{ route('orders.create', ['product' => $product->slug, 'slot' => $slot->id]) }}" class="cta-primary mt-4">
                                            Оформить заказ
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="muted-panel">
                    <p class="text-lg font-semibold text-white">Как проходит выдача</p>
                    <div class="mt-4 grid gap-3">
                        <div class="order-stage order-stage-complete">
                            <div class="order-stage-index">01</div>
                            <div>
                                <p class="font-semibold text-white">Создание заказа</p>
                                <p class="mt-1 text-sm leading-7 text-slate-300">Клиент указывает email и выбирает слот аренды.</p>
                            </div>
                        </div>
                        <div class="order-stage order-stage-active">
                            <div class="order-stage-index">02</div>
                            <div>
                                <p class="font-semibold text-white">Подтверждение оплаты</p>
                                <p class="mt-1 text-sm leading-7 text-slate-300">После перевода нужно отправить чек в Telegram {{ $settings->telegram_contact ?: '@unlockrental' }}.</p>
                            </div>
                        </div>
                        <div class="order-stage">
                            <div class="order-stage-index">03</div>
                            <div>
                                <p class="font-semibold text-white">Получение данных</p>
                                <p class="mt-1 text-sm leading-7 text-slate-300">После подтверждения система закрепляет аккаунт и показывает логин с паролем на странице заказа.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
