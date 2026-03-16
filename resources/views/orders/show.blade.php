@php
    $telegramContact = $settings->telegram_contact ?: '@unlockrental';
    $telegramUsername = ltrim($telegramContact, '@');
    $telegramUrl = filled($telegramUsername) ? 'https://t.me/' . $telegramUsername : null;
@endphp

<x-public-layout :settings="$settings" :title="'Заказ ' . $order->order_number . ' - UnlockRental'">
    <section
        class="section-shell py-12"
        x-data="{
            copiedLabel: '',
            shouldPoll: @js($order->status->value !== 'completed' && ! $order->account),
            copy(text, label) {
                if (!text) {
                    return;
                }

                navigator.clipboard.writeText(text).then(() => {
                    this.copiedLabel = label;
                    setTimeout(() => this.copiedLabel = '', 1800);
                });
            },
            startPolling() {
                if (!this.shouldPoll) {
                    return;
                }

                setInterval(() => {
                    if (document.visibilityState === 'visible') {
                        window.location.reload();
                    }
                }, 15000);
            },
        }"
        x-init="startPolling()"
    >
        <div class="grid gap-8 lg:grid-cols-[1fr_.95fr]">
            <div class="space-y-6">
                <div class="glass-panel p-7">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <span class="eyebrow">Заказ {{ $order->order_number }}</span>
                            <h1 class="mt-4 text-4xl font-extrabold">{{ $order->product->name }}</h1>
                            <p class="mt-4 text-base leading-8 text-slate-300">
                                Период: {{ $order->periodLabel() }} · Сумма: {{ number_format($order->amount, 0, ',', ' ') }} RUB
                            </p>
                        </div>
                        <span class="status-pill {{ $order->status->value === 'completed' ? 'bg-emerald-400/15 text-emerald-200' : 'bg-amber-400/15 text-amber-200' }}">
                            {{ $order->status->label() }}
                        </span>
                    </div>
                </div>

                @if ($order->account)
                    <div class="glass-panel p-7">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <span class="eyebrow">Данные для входа</span>
                            <p x-cloak x-show="copiedLabel" class="text-sm text-emerald-200">
                                Скопировано: <span x-text="copiedLabel"></span>
                            </p>
                        </div>

                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="muted-panel">
                                <p class="text-sm text-slate-400">Логин</p>
                                <div class="mt-3 flex items-center justify-between gap-3">
                                    <p class="mono text-lg text-white">{{ $order->account->username }}</p>
                                    <button type="button" class="label-chip" @click="copy(@js($order->account->username), 'логин')">Копировать</button>
                                </div>
                            </div>
                            <div class="muted-panel">
                                <p class="text-sm text-slate-400">Пароль</p>
                                <div class="mt-3 flex items-center justify-between gap-3">
                                    <p class="mono text-lg text-white">{{ $order->account->password }}</p>
                                    <button type="button" class="label-chip" @click="copy(@js($order->account->password), 'пароль')">Копировать</button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="step-card">
                                <p class="text-sm text-slate-400">Доступ активен до</p>
                                <p class="mt-2 text-xl font-bold text-white">{{ $order->access_expires_at?->format('d.m.Y H:i') }}</p>
                            </div>
                            <div class="step-card">
                                <p class="text-sm text-slate-400">Поддержка</p>
                                <p class="mt-2 text-sm leading-7 text-slate-300">
                                    Если письмо не пришло или нужен повторный доступ, напишите в Telegram {{ $telegramContact }}.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="space-y-6">
                @if ($order->status->value !== 'completed')
                    <div class="glass-panel p-7">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <span class="eyebrow">Что делать дальше</span>
                            <p x-cloak x-show="copiedLabel" class="text-sm text-emerald-200">
                                Скопировано: <span x-text="copiedLabel"></span>
                            </p>
                        </div>

                        <div class="mt-6 grid gap-4">
                            <div class="muted-panel">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm text-slate-400">Сумма к оплате</p>
                                        <p class="mt-2 text-3xl font-extrabold text-white">{{ number_format($order->amount, 0, ',', ' ') }} RUB</p>
                                    </div>
                                    <button type="button" class="label-chip" @click="copy(@js((string) $order->amount), 'сумма')">Копировать</button>
                                </div>
                            </div>

                            <div class="muted-panel">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm text-slate-400">Номер карты</p>
                                        <p class="mono mt-2 text-lg text-white">{{ $settings->payment_card_number ?: 'Не заполнено в админке' }}</p>
                                    </div>
                                    @if ($settings->payment_card_number)
                                        <button type="button" class="label-chip" @click="copy(@js($settings->payment_card_number), 'номер карты')">Копировать</button>
                                    @endif
                                </div>
                            </div>

                            <div class="muted-panel">
                                <p class="text-sm text-slate-400">Получатель</p>
                                <p class="mt-2 text-lg text-white">{{ $settings->payment_recipient_name ?: 'Не заполнено' }}</p>
                                <p class="mt-2 text-sm text-slate-400">{{ $settings->payment_bank_name ?: 'Банк не указан' }}</p>
                                @if ($settings->sbp_phone)
                                    <div class="mt-4 flex items-center justify-between gap-3">
                                        <div>
                                            <p class="text-sm text-slate-400">СБП</p>
                                            <p class="mono mt-1 text-white">{{ $settings->sbp_phone }}</p>
                                        </div>
                                        <button type="button" class="label-chip" @click="copy(@js($settings->sbp_phone), 'номер СБП')">Копировать</button>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mt-6 grid gap-3">
                            <div class="step-card">
                                <p class="mono text-sm text-amber-200">Шаг 1</p>
                                <p class="mt-2 text-white">Переведите точную сумму по карте или через СБП.</p>
                            </div>
                            <div class="step-card">
                                <p class="mono text-sm text-amber-200">Шаг 2</p>
                                <p class="mt-2 text-white">Отправьте чек и номер заказа {{ $order->order_number }} в Telegram {{ $telegramContact }}.</p>
                            </div>
                            <div class="step-card">
                                <p class="mono text-sm text-amber-200">Шаг 3</p>
                                <p class="mt-2 text-white">После подтверждения оплаты данные для входа появятся на этой странице и придут на email.</p>
                            </div>
                        </div>

                        <div class="mt-6 rounded-[1.75rem] border border-amber-300/20 bg-amber-400/10 p-5 text-sm leading-7 text-amber-50">
                            @if ($settings->payment_comment)
                                <p>Комментарий к переводу: {{ $settings->payment_comment }}</p>
                            @else
                                <p>После оплаты отправьте чек без ожидания, чтобы заказ быстрее подтвердили.</p>
                            @endif

                            <p class="mt-3 text-amber-100/90">
                                Эта страница проверяет статус автоматически. После подтверждения здесь появятся логин и пароль.
                            </p>

                            @if ($telegramUrl)
                                <a href="{{ $telegramUrl }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex cta-primary">
                                    Открыть Telegram
                                </a>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="glass-panel p-7">
                        <span class="eyebrow">Статус</span>
                        <h2 class="mt-4 text-2xl font-bold">Оплата подтверждена</h2>
                        <p class="mt-4 text-sm leading-7 text-slate-300">
                            Аккаунт закреплён за этим заказом. Если письмо не пришло, проверьте папку со спамом или напишите в Telegram {{ $telegramContact }}.
                        </p>
                    </div>
                @endif

                <div class="glass-panel p-7">
                    <span class="eyebrow">Сводка</span>
                    <div class="mt-6 summary-stack">
                        <div class="summary-row">
                            <span class="summary-label">Номер заказа</span>
                            <div class="flex items-center gap-3">
                                <span class="summary-value">{{ $order->order_number }}</span>
                                <button type="button" class="label-chip" @click="copy(@js($order->order_number), 'номер заказа')">Копировать</button>
                            </div>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Email покупателя</span>
                            <span class="summary-value">{{ $order->customer_email }}</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Срок аренды</span>
                            <span class="summary-value">{{ $order->periodLabel() }}</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Сумма</span>
                            <span class="summary-value">{{ number_format($order->amount, 0, ',', ' ') }} RUB</span>
                        </div>
                        <div class="summary-row">
                            <span class="summary-label">Создан</span>
                            <span class="summary-value">{{ $order->created_at?->format('d.m.Y H:i') }}</span>
                        </div>
                        @if ($order->paid_at)
                            <div class="summary-row">
                                <span class="summary-label">Оплата подтверждена</span>
                                <span class="summary-value">{{ $order->paid_at->format('d.m.Y H:i') }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
