<x-public-layout :settings="$settings" :title="$product->name . ' - UnlockRental'">
    <section class="section-shell py-12">
        <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-300 transition hover:text-white">
            <span>←</span>
            Назад к каталогу
        </a>

        <div class="mt-8 grid gap-8 lg:grid-cols-[1.05fr_.95fr]">
            <div class="glass-panel overflow-hidden">
                <div class="aspect-[16/10] overflow-hidden border-b border-white/10">
                    <img src="{{ $product->primaryScreenshotUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                </div>

                @if (count($product->screenshotUrls()) > 1)
                    <div class="grid grid-cols-3 gap-3 border-b border-white/10 p-4">
                        @foreach ($product->screenshotUrls() as $url)
                            <div class="overflow-hidden rounded-2xl border border-white/10">
                                <img src="{{ $url }}" alt="{{ $product->name }}" class="h-24 w-full object-cover">
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="p-6">
                    <p class="eyebrow">Описание</p>
                    <div class="prose prose-invert mt-6 max-w-none prose-p:text-slate-300">
                        {!! $product->description !!}
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="glass-panel p-7">
                    <span class="eyebrow">Условия заказа</span>
                    <h1 class="mt-4 text-4xl font-extrabold">{{ $product->name }}</h1>
                    <p class="mt-4 text-base leading-8 text-slate-300">{{ $product->short_description }}</p>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <span class="label-chip">Данные на email</span>
                        <span class="label-chip">Чек в Telegram</span>
                        <span class="label-chip">Оплата переводом</span>
                    </div>

                    <div class="mt-6 summary-stack">
                        <div class="summary-row">
                            <span class="summary-label">Стоимость</span>
                            <span class="summary-value">от {{ number_format($product->lowestPrice(), 0, ',', ' ') }} RUB</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Варианты срока</span>
                            <span class="summary-value">{{ $product->orderedSlots()->count() }}</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Куда отправить чек</span>
                            <span class="summary-value">{{ $settings->telegram_contact ?: '@unlockrental' }}</span>
                        </div>
                    </div>
                </div>

                <div class="grid gap-4">
                    @foreach ($product->orderedSlots() as $slot)
                        <div class="product-card p-6">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="mono text-sm text-amber-200">Период аренды</p>
                                    <h2 class="mt-2 text-2xl font-bold">{{ $slot->label() }}</h2>
                                    <p class="mt-2 text-sm text-slate-300">Срок начнётся после подтверждения оплаты. Ориентировочно до {{ $slot->expiresAt()->format('d.m.Y H:i') }}.</p>
                                    <p class="mt-3 text-sm text-slate-400">После подтверждения на email придут логин, пароль и срок действия доступа.</p>
                                </div>
                                <div class="text-left sm:text-right">
                                    <p class="text-3xl font-extrabold">{{ number_format($slot->price, 0, ',', ' ') }} RUB</p>
                                    <a href="{{ route('orders.create', ['product' => $product->slug, 'slot' => $slot->id]) }}" class="cta-primary mt-4">
                                        Заказать
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="muted-panel">
                    <p class="text-lg font-semibold text-white">Как проходит покупка</p>
                    <div class="mt-4 grid gap-3 text-sm leading-7 text-slate-300 sm:grid-cols-3">
                        <p>1. Выберите срок и оформите заказ на сайте.</p>
                        <p>2. Оплатите сумму по реквизитам и отправьте чек.</p>
                        <p>3. После подтверждения доступ придёт на email.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
