<x-public-layout :settings="$settings" :title="'Заказ ' . $order->order_number . ' - UnlockRental'">
    <section class="section-shell py-12">
        <div class="grid gap-8 lg:grid-cols-[1fr_.95fr]">
            <div class="space-y-6">
                <div class="glass-panel p-7">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <span class="eyebrow">Заказ {{ $order->order_number }}</span>
                            <h1 class="mt-4 text-4xl font-extrabold">{{ $order->product->name }}</h1>
                            <p class="mt-4 text-base leading-8 text-slate-300">
                                Период: {{ $order->period->label() }} · Сумма: {{ number_format($order->amount, 0, ',', ' ') }} RUB
                            </p>
                        </div>
                        <span class="status-pill {{ $order->status->value === 'completed' ? 'bg-emerald-400/15 text-emerald-200' : 'bg-amber-400/15 text-amber-200' }}">
                            {{ $order->status->label() }}
                        </span>
                    </div>
                </div>

                @if ($order->account)
                    <div x-data class="glass-panel p-7">
                        <span class="eyebrow">Данные для входа</span>
                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-5">
                                <p class="text-sm text-slate-400">Логин</p>
                                <div class="mt-2 flex items-center justify-between gap-3">
                                    <p class="mono text-lg text-white">{{ $order->account->username }}</p>
                                    <button type="button" class="label-chip" @click="navigator.clipboard.writeText('{{ $order->account->username }}')">Копировать</button>
                                </div>
                            </div>
                            <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-5">
                                <p class="text-sm text-slate-400">Пароль</p>
                                <div class="mt-2 flex items-center justify-between gap-3">
                                    <p class="mono text-lg text-white">{{ $order->account->password }}</p>
                                    <button type="button" class="label-chip" @click="navigator.clipboard.writeText('{{ $order->account->password }}')">Копировать</button>
                                </div>
                            </div>
                        </div>
                        <p class="mt-5 text-sm leading-7 text-slate-300">
                            Доступ активен до {{ $order->access_expires_at?->format('d.m.Y H:i') }}. Проверка статуса лицензии доступна через API `/api/license/check`.
                        </p>
                    </div>
                @endif
            </div>

            <div class="space-y-6">
                @if ($order->status->value !== 'completed')
                    <div class="glass-panel p-7">
                        <span class="eyebrow">Реквизиты к оплате</span>
                        <div class="mt-6 space-y-4 text-sm text-slate-300">
                            <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-5">
                                <p class="text-slate-400">Номер карты</p>
                                <p class="mono mt-2 text-lg text-white">{{ $settings->payment_card_number ?: 'Не заполнено в админке' }}</p>
                            </div>
                            <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-5">
                                <p class="text-slate-400">Получатель</p>
                                <p class="mt-2 text-lg text-white">{{ $settings->payment_recipient_name ?: 'Не заполнено' }}</p>
                            </div>
                            <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-5">
                                <p class="text-slate-400">Банк / СБП</p>
                                <p class="mt-2 text-lg text-white">{{ $settings->payment_bank_name ?: 'Не заполнено' }}</p>
                                <p class="mt-2 text-sm text-slate-400">{{ $settings->sbp_phone ?: 'СБП не указан' }}</p>
                            </div>
                            <div class="rounded-3xl border border-amber-300/20 bg-amber-400/10 p-5 text-amber-50">
                                Переведите оплату и отправьте чек в Telegram {{ $settings->telegram_contact ?: '@unlockrental' }}.
                                @if ($settings->payment_comment)
                                    <div class="mt-2 text-sm text-amber-100/90">Комментарий к переводу: {{ $settings->payment_comment }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="glass-panel p-7">
                        <span class="eyebrow">Статус</span>
                        <h2 class="mt-4 text-2xl font-bold">Оплата подтверждена</h2>
                        <p class="mt-4 text-sm leading-7 text-slate-300">
                            Аккаунт закреплён за этим заказом. Если письмо не пришло, проверьте папку со спамом или напишите в Telegram {{ $settings->telegram_contact ?: '@unlockrental' }}.
                        </p>
                    </div>
                @endif

                <div class="glass-panel p-7">
                    <span class="eyebrow">Итог</span>
                    <div class="mt-6 grid gap-4">
                        <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-5">
                            <p class="text-sm text-slate-400">Email покупателя</p>
                            <p class="mt-2 text-lg text-white">{{ $order->customer_email }}</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-5">
                            <p class="text-sm text-slate-400">Сумма к оплате</p>
                            <p class="mt-2 text-3xl font-extrabold text-white">{{ number_format($order->amount, 0, ',', ' ') }} RUB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
