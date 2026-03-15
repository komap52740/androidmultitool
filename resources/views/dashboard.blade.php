<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">Личный кабинет</p>
                <h2 class="mt-3 text-3xl font-bold text-white">
                    Мои заказы
                </h2>
            </div>
            <a href="{{ route('products.index') }}" class="cta-secondary">
                Перейти в каталог
            </a>
        </div>
    </x-slot>

    <div class="section-shell py-10">
        @if ($orders->isEmpty())
            <div class="glass-panel p-8 text-center text-slate-300">
                Пока заказов нет. Создайте первый заказ в каталоге, и он появится здесь.
            </div>
        @else
            <div class="grid gap-5">
                @foreach ($orders as $order)
                    <div class="glass-panel p-6">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div class="space-y-2">
                                <div class="flex flex-wrap items-center gap-3">
                                    <p class="mono text-sm text-amber-200">{{ $order->order_number }}</p>
                                    <span class="status-pill {{ $order->status->value === 'completed' ? 'bg-emerald-400/15 text-emerald-200' : 'bg-amber-400/15 text-amber-200' }}">
                                        {{ $order->status->label() }}
                                    </span>
                                </div>
                                <h3 class="text-2xl font-bold">{{ $order->product->name }}</h3>
                                <p class="text-sm text-slate-300">
                                    Период: {{ $order->period->label() }} · Сумма: {{ number_format($order->amount, 0, ',', ' ') }} RUB
                                </p>
                                @if ($order->access_expires_at)
                                    <p class="text-sm text-slate-400">
                                        Активен до {{ $order->access_expires_at->format('d.m.Y H:i') }}
                                    </p>
                                @endif
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('orders.show', $order->public_id) }}" class="cta-primary">
                                    Открыть заказ
                                </a>
                                @if ($order->account)
                                    <span class="label-chip">Логин: {{ $order->account->username }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
