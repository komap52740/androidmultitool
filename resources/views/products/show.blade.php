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
                    <span class="eyebrow">Доступ по заказу</span>
                    <h1 class="mt-4 text-4xl font-extrabold">{{ $product->name }}</h1>
                    <p class="mt-4 text-base leading-8 text-slate-300">{{ $product->short_description }}</p>

                    <div class="mt-6 flex flex-wrap gap-2">
                        <span class="label-chip">Выдача на email</span>
                        <span class="label-chip">Telegram для чеков</span>
                        <span class="label-chip">Ручная оплата</span>
                    </div>
                </div>

                <div class="grid gap-4">
                    @foreach (\App\Enums\ProductPeriod::cases() as $period)
                        <div class="product-card p-6">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="mono text-sm text-amber-200">Срок доступа</p>
                                    <h2 class="mt-2 text-2xl font-bold">{{ $product->labelForPeriod($period) }}</h2>
                                    <p class="mt-2 text-sm text-slate-300">Срок действия будет рассчитан с момента подтверждения оплаты. Ориентировочно до {{ now()->addHours($product->durationForPeriod($period))->format('d.m.Y H:i') }}.</p>
                                </div>
                                <div class="text-left sm:text-right">
                                    <p class="text-3xl font-extrabold">{{ number_format($product->priceForPeriod($period), 0, ',', ' ') }} RUB</p>
                                    <a href="{{ route('orders.create', ['product' => $product->slug, 'period' => $period->value]) }}" class="cta-primary mt-4">
                                        Оформить
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
