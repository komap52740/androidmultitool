<x-public-layout :settings="$settings" :title="'Оформление заказа - ' . $product->name">
    <section class="section-shell py-12">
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
            </div>

            <div class="glass-panel p-7">
                <form method="POST" action="{{ route('orders.store', $product->slug) }}" class="space-y-6">
                    @csrf

                    <div>
                        <label class="field-label" for="customer_name">Имя</label>
                        <input id="customer_name" name="customer_name" type="text" class="field-input" value="{{ old('customer_name', auth()->user()->name ?? '') }}" placeholder="Как к вам обращаться">
                        @error('customer_name')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="field-label" for="customer_email">Email</label>
                        <input id="customer_email" name="customer_email" type="email" class="field-input" value="{{ old('customer_email', auth()->user()->email ?? '') }}" placeholder="name@example.com">
                        @error('customer_email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <p class="field-label">Период аренды</p>
                        <div class="grid gap-3 sm:grid-cols-2">
                            @foreach (\App\Enums\ProductPeriod::cases() as $period)
                                <label class="product-card cursor-pointer p-5">
                                    <input type="radio" name="period" value="{{ $period->value }}" class="sr-only" @checked(old('period', $selectedPeriod ?: \App\Enums\ProductPeriod::Hours24->value) === $period->value)>
                                    <p class="mono text-sm text-amber-200">Период аренды</p>
                                    <p class="mt-2 text-xl font-bold">{{ $product->labelForPeriod($period) }}</p>
                                    <p class="mt-2 text-sm text-slate-300">{{ number_format($product->priceForPeriod($period), 0, ',', ' ') }} RUB</p>
                                </label>
                            @endforeach
                        </div>
                        @error('period')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="rounded-3xl border border-amber-300/20 bg-amber-400/10 p-5 text-sm leading-7 text-amber-50">
                        Реквизиты появятся сразу после создания заказа. Онлайн-эквайринг не используется, перевод выполняется вручную.
                    </div>

                    <button type="submit" class="cta-primary w-full">
                        Создать заказ
                    </button>
                </form>
            </div>
        </div>
    </section>
</x-public-layout>
