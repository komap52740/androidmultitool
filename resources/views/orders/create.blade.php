@php
    $selectedSlotId = (string) old('product_slot_id', $selectedSlotId ?: optional($product->firstSlot())->id);
    $slotPayload = $product->orderedSlots()->map(fn ($slot) => [
        'id' => (string) $slot->id,
        'label' => $slot->label(),
        'price' => $slot->price,
        'price_formatted' => number_format($slot->price, 0, ',', ' ') . ' RUB',
    ])->values();
@endphp

<x-public-layout :settings="$settings" :title="'Оформление заказа - ' . $product->name">
    <section
        class="section-shell py-12"
        x-data="{
            selectedSlotId: @js($selectedSlotId),
            slots: @js($slotPayload),
            get selectedSlot() {
                return this.slots.find((slot) => String(slot.id) === String(this.selectedSlotId)) ?? null;
            },
        }"
    >
        <a href="{{ route('products.show', $product->slug) }}" class="ghost-link">
            <span>←</span>
            Назад к товару
        </a>

        <div class="mt-8 grid gap-8 lg:grid-cols-[.92fr_1.08fr]">
            <div class="space-y-6">
                <div class="glass-panel overflow-hidden">
                    <div class="relative aspect-[16/10] overflow-hidden border-b border-white/10">
                        <img src="{{ $product->primaryScreenshotUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/15 to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-6">
                            <span class="label-chip-strong">Оформление заказа</span>
                        </div>
                    </div>

                    <div class="p-7">
                        <h1 class="text-4xl font-extrabold">{{ $product->name }}</h1>
                        <p class="mt-4 text-base leading-8 text-slate-300">{{ $product->short_description }}</p>

                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="panel-soft">
                                <p class="text-sm text-slate-400">После подтверждения</p>
                                <p class="mt-2 text-base font-semibold text-white">Данные видны на странице заказа</p>
                            </div>
                            <div class="panel-soft">
                                <p class="text-sm text-slate-400">Дополнительно</p>
                                <p class="mt-2 text-base font-semibold text-white">Логин и пароль уходят на email</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="glass-panel p-7">
                    <p class="text-lg font-semibold text-white">После создания заказа</p>
                    <div class="mt-5 grid gap-3">
                        <div class="order-stage order-stage-complete">
                            <div class="order-stage-index">01</div>
                            <div>
                                <p class="font-semibold text-white">Система покажет реквизиты</p>
                                <p class="mt-1 text-sm leading-7 text-slate-300">На странице заказа появятся сумма, номер заказа, карта и СБП для перевода.</p>
                            </div>
                        </div>
                        <div class="order-stage order-stage-active">
                            <div class="order-stage-index">02</div>
                            <div>
                                <p class="font-semibold text-white">Чек нужно отправить в Telegram</p>
                                <p class="mt-1 text-sm leading-7 text-slate-300">Для подтверждения оплаты используйте {{ $settings->telegram_contact ?: '@unlockrental' }}.</p>
                            </div>
                        </div>
                        <div class="order-stage">
                            <div class="order-stage-index">03</div>
                            <div>
                                <p class="font-semibold text-white">Доступ появится автоматически</p>
                                <p class="mt-1 text-sm leading-7 text-slate-300">После подтверждения на странице заказа появятся логин, пароль и срок действия доступа.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="muted-panel">
                    <p class="text-lg font-semibold text-white">Что важно указать</p>
                    <div class="mt-4 space-y-3 text-sm leading-7 text-slate-300">
                        <p>Email используется для отправки логина и пароля после подтверждения оплаты.</p>
                        <p>Имя помогает быстрее сопоставить перевод с чеком, если оплат много.</p>
                        <p>Оплата проводится вручную, онлайн-эквайринг на сайте не используется.</p>
                    </div>
                </div>
            </div>

            <div class="glass-panel p-7 sticky-panel">
                <form method="POST" action="{{ route('orders.store', $product->slug) }}" class="space-y-6">
                    @csrf

                    <div class="rounded-[1.75rem] border border-amber-300/20 bg-amber-400/10 p-5">
                        <p class="mono text-xs uppercase tracking-[0.22em] text-amber-100">Сводка заказа</p>
                        <div class="mt-4 grid gap-3">
                            <div class="summary-row py-0">
                                <span class="summary-label">Программа</span>
                                <span class="summary-value">{{ $product->name }}</span>
                            </div>
                            <div class="summary-row py-0">
                                <span class="summary-label">Срок</span>
                                <span class="summary-value" x-text="selectedSlot ? selectedSlot.label : 'Выберите слот'"></span>
                            </div>
                            <div class="summary-row py-0">
                                <span class="summary-label">Сумма</span>
                                <span class="summary-value text-xl" x-text="selectedSlot ? selectedSlot.price_formatted : '—'"></span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="field-label" for="customer_name">Имя</label>
                        <input id="customer_name" name="customer_name" type="text" class="field-input" value="{{ old('customer_name', auth()->user()->name ?? '') }}" placeholder="Как к вам обращаться">
                        <p class="mt-2 text-sm text-slate-400">Например: Игорь, мастерская Иванов или название сервисного центра.</p>
                        @error('customer_name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="field-label" for="customer_email">Email</label>
                        <input id="customer_email" name="customer_email" type="email" class="field-input" value="{{ old('customer_email', auth()->user()->email ?? '') }}" placeholder="name@example.com">
                        <p class="mt-2 text-sm text-slate-400">После подтверждения оплаты на этот адрес будут отправлены данные для входа.</p>
                        @error('customer_email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-4">
                            <p class="field-label mb-0">Слот аренды</p>
                            <span class="text-sm text-slate-400" x-text="selectedSlot ? selectedSlot.price_formatted : ''"></span>
                        </div>

                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            @foreach ($product->orderedSlots() as $slot)
                                <label
                                    class="choice-card cursor-pointer"
                                    :class="String(selectedSlotId) === @js((string) $slot->id) ? 'choice-card-active' : ''"
                                >
                                    <input
                                        type="radio"
                                        name="product_slot_id"
                                        value="{{ $slot->id }}"
                                        class="sr-only"
                                        @checked($selectedSlotId === (string) $slot->id)
                                        @change="selectedSlotId = @js((string) $slot->id)"
                                    >
                                    <p class="mono text-xs uppercase tracking-[0.22em] text-slate-400">Срок доступа</p>
                                    <p class="mt-2 text-xl font-bold">{{ $slot->label() }}</p>
                                    <p class="mt-3 text-sm font-semibold text-white">{{ number_format($slot->price, 0, ',', ' ') }} RUB</p>
                                    <p class="mt-3 text-sm leading-7 text-slate-400">После подтверждения перевода данные для входа будут доступны на странице заказа.</p>
                                </label>
                            @endforeach
                        </div>
                        @error('product_slot_id')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="muted-panel">
                        <p class="text-lg font-semibold text-white">Как проходит подтверждение</p>
                        <div class="mt-4 summary-stack">
                            <div class="summary-row">
                                <span class="summary-label">После заказа</span>
                                <span class="summary-value">Реквизиты и сумма к оплате</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label">Отправка чека</span>
                                <span class="summary-value">{{ $settings->telegram_contact ?: '@unlockrental' }}</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label">Выдача доступа</span>
                                <span class="summary-value">На сайте и email</span>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-[1.75rem] border border-white/10 bg-white/[0.04] p-5 text-sm leading-7 text-slate-300">
                        Реквизиты появятся сразу после создания заказа. Сайт не принимает онлайн-платежи: перевод выполняется вручную по указанным данным.
                    </div>

                    <button type="submit" class="cta-primary w-full">
                        Создать заказ и получить реквизиты
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-public-layout>
