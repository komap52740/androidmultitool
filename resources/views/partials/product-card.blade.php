<article class="product-card">
    @php($firstSlot = $product->firstSlot())
    <div class="aspect-[4/3] overflow-hidden border-b border-white/10 bg-slate-900/80">
        <img src="{{ $product->primaryScreenshotUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
    </div>

    <div class="p-6">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h3 class="text-2xl font-bold">{{ $product->name }}</h3>
                <p class="mt-3 text-sm leading-7 text-slate-300">{{ $product->short_description }}</p>
            </div>
            <span class="label-chip mono">от {{ number_format($product->lowestPrice(), 0, ',', ' ') }} RUB</span>
        </div>

        <div class="mt-6 flex flex-wrap gap-2">
            @foreach ($product->orderedSlots() as $slot)
                <span class="label-chip">{{ $slot->label() }}</span>
            @endforeach
        </div>

        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 text-sm text-slate-400">
            <span>{{ $product->orderedSlots()->count() }} вариантов срока</span>
            <span>Выдача после подтверждения оплаты</span>
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="{{ route('products.show', $product->slug) }}" class="cta-primary">Подробнее</a>
            @if ($firstSlot)
                <a href="{{ route('orders.create', ['product' => $product->slug, 'slot' => $firstSlot->id]) }}" class="cta-secondary">Оформить заказ</a>
            @endif
        </div>
    </div>
</article>
