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
        <div class="grid gap-8 lg:grid-cols-[.95fr_1.05fr]">
            <div class="space-y-6">
                <div class="glass-panel p-7">
                    <span class="eyebrow">Оформление заказа</span>
                    <h1 class="mt-4 text-4xl font-extrabold">{{ $product->name }}</h1>
                    <p class="mt-4 text-base leading-8 text-slate-300">{{ $product->short_description }}</p>
                </div>

                <div class="glass-panel overflow-hidden">
                    <img src="{{ $product->primaryScreenshotUrl() }}" alt="{{ $product->name }}" class="h-72 w-full object-cover">
                </div>

                <div class="glass-panel p-6">
                    <h2 class="text-2xl font-bold">После оформления</h2>
                    <ol class="mt-4 space-y-3 text-sm leading-7 text-slate-300">
                        <li>1. После оформления появятся номер заказа, сумма и реквизиты для перевода.</li>
                        <li>2. Оплата принимается по СБП или на карту.</li>
                        <li>3. Чек нужно отправить в Telegram {{ $settings->telegram_contact ?: '@unlockrental' }}.</li>
                        <li>4. После подтверждения оплаты данные для входа придут на указанный email.</li>
                    </ol>
                </div>

                <div class="muted-panel">
                    <p class="text-lg font-semibold text-white">Что важно указать</p>
                    <div class="mt-4 space-y-3 text-sm leading-7 text-slate-300">
                        <p>Email нужен для выдачи логина и пароля.</p>
                        <p>Имя используется в заказе и поможет быстрее сверить перевод с чеком.</p>
                        <p>Онлайн-эквайринг не используется, оплата полностью ручная.</p>
                    </div>
                </div>
            </div>

            <div class="glass-panel p-7">
                <form method="POST" action="{{ route('orders.store', $product->slug) }}" class="space-y-6">
                    @csrf

                    <div>
                        <label class="field-label" for="customer_name">Имя</label>
                        <input id="customer_name" name="customer_name" type="text" class="field-input" value="{{ old('customer_name', auth()->user()->name ?? '') }}" placeholder="Как к вам обращаться">
                        <p class="mt-2 text-sm text-slate-400">Например: Игорь или Сервисный центр Иванов.</p>
                        @error('customer_name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="field-label" for="customer_email">Email</label>
                        <input id="customer_email" name="customer_email" type="email" class="field-input" value="{{ old('customer_email', auth()->user()->email ?? '') }}" placeholder="name@example.com">
                        <p class="mt-2 text-sm text-slate-400">На этот адрес будут отправлены данные для входа после подтверждения оплаты.</p>
                        @error('customer_email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <p class="field-label">Период аренды</p>
                        <div class="grid gap-3 sm:grid-cols-2">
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
                                    <p class="mono text-sm text-amber-200">Период аренды</p>
                                    <p class="mt-2 text-xl font-bold">{{ $slot->label() }}</p>
                                    <p class="mt-2 text-sm text-slate-300">{{ number_format($slot->price, 0, ',', ' ') }} RUB</p>
                                    <p class="mt-3 text-sm text-slate-400">Доступ начнётся после подтверждения перевода.</p>
                                </label>
                            @endforeach
                        </div>
                        @error('product_slot_id')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="muted-panel">
                        <p class="text-lg font-semibold text-white">Проверка заказа</p>
                        <div class="mt-4 summary-stack">
                            <div class="summary-row">
                                <span class="summary-label">Программа</span>
                                <span class="summary-value">{{ $product->name }}</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label">Выбранный срок</span>
                                <span class="summary-value" x-text="selectedSlot ? selectedSlot.label : 'Выберите слот'"></span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label">Сумма к оплате</span>
                                <span class="summary-value text-xl" x-text="selectedSlot ? selectedSlot.price_formatted : '—'"></span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label">Отправка чека</span>
                                <span class="summary-value">{{ $settings->telegram_contact ?: '@unlockrental' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-3xl border border-amber-300/20 bg-amber-400/10 p-5 text-sm leading-7 text-amber-50">
                        Реквизиты появятся сразу после создания заказа. Онлайн-эквайринг не используется, перевод выполняется вручную.
                    </div>

                    <button type="submit" class="cta-primary w-full">
                        Создать заказ и получить реквизиты
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-public-layout>
