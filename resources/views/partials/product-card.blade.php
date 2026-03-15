<article class="product-card">
    <div class="aspect-[4/3] overflow-hidden border-b border-white/10 bg-slate-900/80">
        <img src="{{ $product->primaryScreenshotUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
    </div>

    <div class="p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h3 class="text-2xl font-bold">{{ $product->name }}</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">{{ $product->short_description }}</p>
            </div>
            <span class="label-chip mono">от {{ number_format($product->price_6_hours, 0, ',', ' ') }} RUB</span>
        </div>

        <div class="mt-6 flex flex-wrap gap-2">
            @foreach (\App\Enums\ProductPeriod::cases() as $period)
                <span class="label-chip">{{ $product->labelForPeriod($period) }}</span>
            @endforeach
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('products.show', $product->slug) }}" class="cta-primary">Подробнее</a>
            <a href="{{ route('orders.create', ['product' => $product->slug, 'period' => \App\Enums\ProductPeriod::Hours6->value]) }}" class="cta-secondary">Оформить заказ</a>
        </div>
    </div>
</article>
