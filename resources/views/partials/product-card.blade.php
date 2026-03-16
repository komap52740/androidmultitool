@php
    $firstSlot = $product->firstSlot();
    $slots = $product->orderedSlots();
    $previewSlots = $slots->take(3);
    $hiddenSlotsCount = max(0, $slots->count() - $previewSlots->count());
@endphp

<article class="product-card group">
    <div class="product-card-frame">
        <div class="product-media">
            <img src="{{ $product->primaryScreenshotUrl() }}" alt="{{ $product->name }}">
            <div class="product-overlay"></div>

            <div class="absolute inset-x-0 top-0 flex items-start justify-between gap-3 p-4">
                <span class="label-chip-strong mono">{{ $slots->count() }} срока</span>
                <span class="label-chip bg-slate-950/80 text-white">от {{ number_format($product->lowestPrice(), 0, ',', ' ') }} RUB</span>
            </div>

            @if ($firstSlot)
                <div class="absolute inset-x-0 bottom-0 p-4">
                    <div class="rounded-2xl border border-white/10 bg-slate-950/75 px-4 py-3 backdrop-blur-sm">
                        <p class="mono text-xs uppercase tracking-[0.22em] text-slate-400">Первый доступный слот</p>
                        <p class="mt-2 text-base font-semibold text-white">{{ $firstSlot->label() }}</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="product-card-body">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-2xl font-bold">{{ $product->name }}</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-300">{{ $product->short_description }}</p>
                </div>
            </div>

            <div class="mt-5 flex flex-wrap gap-2">
                @foreach ($previewSlots as $slot)
                    <span class="label-chip">{{ $slot->label() }}</span>
                @endforeach

                @if ($hiddenSlotsCount > 0)
                    <span class="label-chip">+{{ $hiddenSlotsCount }} ещё</span>
                @endif
            </div>

            <div class="mt-6 grid gap-3 sm:grid-cols-2">
                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-sm text-slate-400">Выдача доступа</p>
                    <p class="mt-2 text-sm font-semibold text-white">На сайте и по email</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-4">
                    <p class="text-sm text-slate-400">Оплата</p>
                    <p class="mt-2 text-sm font-semibold text-white">СБП или перевод на карту</p>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('products.show', $product->slug) }}" class="cta-primary">Открыть товар</a>
                @if ($firstSlot)
                    <a href="{{ route('orders.create', ['product' => $product->slug, 'slot' => $firstSlot->id]) }}" class="cta-secondary">Оформить заказ</a>
                @endif
            </div>
        </div>
    </div>
</article>
