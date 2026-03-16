@php
    $telegramContact = $settings->telegram_contact ?: '@unlockrental';
    $telegramUsername = ltrim($telegramContact, '@');
    $telegramUrl = filled($telegramUsername) ? 'https://t.me/' . $telegramUsername : null;
    $hasAccount = (bool) $order->account;
    $isCompleted = $order->status->value === 'completed' || $hasAccount;
    $isPaid = filled($order->paid_at) || in_array($order->status->value, ['paid', 'completed'], true);
@endphp

<x-public-layout :settings="$settings" :title="'Заказ ' . $order->order_number . ' - UnlockRental'">
    <section
        class="section-shell py-12"
        x-data="{
            copiedLabel: '',
            shouldPoll: @js(! $hasAccount),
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
        <div class="grid gap-8 lg:grid-cols-[1.08fr_.92fr]">
            <div class="space-y-6">
                <div class="glass-panel p-7">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <span class="eyebrow">Заказ {{ $order->order_number }}</span>
                            <h1 class="mt-4 text-4xl font-extrabold">{{ $order->product->name }}</h1>
                            <p class="mt-4 text-base leading-8 text-slate-300">
                                Срок аренды: {{ $order->periodLabel() }} · Сумма: {{ number_format($order->amount, 0, ',', ' ') }} RUB
                            </p>
                        </div>
                        <span class="status-pill {{ $isCompleted ? 'bg-emerald-400/15 text-emerald-200' : ($isPaid ? 'bg-sky-400/15 text-sky-200' : 'bg-amber-400/15 text-amber-200') }}">
                            {{ $order->status->label() }}
                        </span>
                    </div>

                    <div class="mt-7 grid gap-3">
                        <div @class([
                            'order-stage',
                            'order-stage-complete' => true,
                        ])>
                            <div class="order-stage-index">01</div>
                            <div>
                                <p class="font-semibold text-white">Заказ создан</p>
                                <p class="mt-1 text-sm leading-7 text-slate-300">Реквизиты и инструкция для перевода уже доступны ниже на странице.</p>
                            </div>
                        </div>
                        <div @class([
                            'order-stage',
                            'order-stage-complete' => $isPaid,
                            'order-stage-active' => ! $isPaid,
                        ])>
                            <div class="order-stage-index">02</div>
                            <div>
                                <p class="font-semibold text-white">Ожидание подтверждения оплаты</p>
                                <p class="mt-1 text-sm leading-7 text-slate-300">После отправки чека администратор подтверждает перевод и закрепляет аккаунт за заказом.</p>
                            </div>
                        </div>
                        <div @class([
                            'order-stage',
                            'order-stage-complete' => $hasAccount,
                            'order-stage-active' => ! $hasAccount && $isPaid,
                        ])>
                            <div class="order-stage-index">03</div>
                            <div>
                                <p class="font-semibold text-white">Данные для входа</p>
                                <p class="mt-1 text-sm leading-7 text-slate-300">Логин и пароль появляются на этой странице и дополнительно отправляются на email.</p>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($hasAccount)
                    <div class="glass-panel p-7">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <span class="eyebrow">Доступ выдан</span>
                                <h2 class="mt-4 text-3xl font-extrabold">Данные для входа доступны</h2>
                            </div>
                            <p x-cloak x-show="copiedLabel" class="text-sm text-emerald-200">
                                Скопировано: <span x-text="copiedLabel"></span>
                            </p>
                        </div>

                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="panel-soft">
                                <p class="text-sm text-slate-400">Логин</p>
                                <div class="mt-3 flex items-center justify-between gap-3">
                                    <p class="mono text-lg text-white">{{ $order->account->username }}</p>
                                    <button type="button" class="label-chip" @click="copy(@js($order->account->username), 'логин')">Копировать</button>
                                </div>
                            </div>

                            <div class="panel-soft">
                                <p class="text-sm text-slate-400">Пароль</p>
                                <div class="mt-3 flex items-center justify-between gap-3">
                                    <p class="mono text-lg text-white">{{ $order->account->password }}</p>
                                    <button type="button" class="label-chip" @click="copy(@js($order->account->password), 'пароль')">Копировать</button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div class="panel-soft">
                                <p class="text-sm text-slate-400">Доступ активен до</p>
                                <p class="mt-3 text-2xl font-extrabold text-white">{{ $order->access_expires_at?->format('d.m.Y H:i') }}</p>
                                <p class="mt-2 text-sm leading-7 text-slate-300">После этой даты аккаунт перестанет считаться активным.</p>
                            </div>
                            <div class="panel-soft">
                                <p class="text-sm text-slate-400">Поддержка</p>
                                <p class="mt-3 text-sm leading-7 text-slate-300">
                                    Если письмо не пришло или нужен повторный доступ, напишите в Telegram {{ $telegramContact }} и укажите номер заказа.
                                </p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="glass-panel p-7">
                        <span class="eyebrow">Ожидание выдачи</span>
                        <h2 class="mt-4 text-3xl font-extrabold">Данные для входа появятся здесь</h2>
                        <p class="mt-4 text-sm leading-7 text-slate-300">
                            После подтверждения оплаты эта страница обновится автоматически. Здесь будут показаны логин, пароль и срок действия доступа. Те же данные отправятся на email {{ $order->customer_email }}.
                        </p>
                    </div>
                @endif
            </div>

            <div class="space-y-6 sticky-panel">
                @if (! $hasAccount)
                    <div class="glass-panel p-7">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <span class="eyebrow">Оплата заказа</span>
                                <h2 class="mt-4 text-3xl font-extrabold">Что нужно сделать сейчас</h2>
                            </div>
                            <p x-cloak x-show="copiedLabel" class="text-sm text-emerald-200">
                                Скопировано: <span x-text="copiedLabel"></span>
                            </p>
                        </div>

                        <div class="mt-6 grid gap-4">
                            <div class="panel-soft">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <p class="text-sm text-slate-400">Сумма к оплате</p>
                                        <p class="mt-2 text-3xl font-extrabold text-white">{{ number_format($order->amount, 0, ',', ' ') }} RUB</p>
                                    </div>
                                    <button type="button" class="label-chip" @click="copy(@js((string) $order->amount), 'сумма')">Копировать</button>
                                </div>
                            </div>

                            <div class="panel-soft">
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

                            <div class="panel-soft">
                                <p class="text-sm text-slate-400">Получатель</p>
                                <p class="mt-2 text-lg font-semibold text-white">{{ $settings->payment_recipient_name ?: 'Не заполнено' }}</p>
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
                                <p class="mt-2 text-white">После подтверждения доступ появится на этой странице автоматически.</p>
                            </div>
                        </div>

                        <div class="mt-6 rounded-[1.75rem] border border-amber-300/20 bg-amber-400/10 p-5 text-sm leading-7 text-amber-50">
                            @if ($settings->payment_comment)
                                <p>Комментарий к переводу: {{ $settings->payment_comment }}</p>
                            @else
                                <p>После оплаты отправьте чек без задержки, чтобы заказ быстрее подтвердили.</p>
                            @endif

                            <p class="mt-3 text-amber-100/90">
                                Эта страница проверяет статус автоматически каждые 15 секунд, пока доступ не будет выдан.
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
                        <span class="eyebrow">Статус оплаты</span>
                        <h2 class="mt-4 text-2xl font-bold">Оплата подтверждена</h2>
                        <p class="mt-4 text-sm leading-7 text-slate-300">
                            Аккаунт закреплён за этим заказом. Если письмо не пришло, проверьте папку со спамом или свяжитесь с поддержкой через Telegram {{ $telegramContact }}.
                        </p>
                    </div>
                @endif

                <div class="glass-panel p-7">
                    <div class="flex items-center justify-between gap-4">
                        <span class="eyebrow">Сводка</span>
                        <button type="button" class="label-chip" @click="copy(@js($order->order_number), 'номер заказа')">Копировать номер</button>
                    </div>

                    <div class="mt-6 summary-stack">
                        <div class="summary-row">
                            <span class="summary-label">Номер заказа</span>
                            <span class="summary-value">{{ $order->order_number }}</span>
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
                        @if ($order->access_expires_at)
                            <div class="summary-row">
                                <span class="summary-label">Доступ до</span>
                                <span class="summary-value">{{ $order->access_expires_at->format('d.m.Y H:i') }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
