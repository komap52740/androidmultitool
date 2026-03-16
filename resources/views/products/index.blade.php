@php
    $searchIndex = $products->mapWithKeys(fn ($product) => [
        $product->id => \Illuminate\Support\Str::lower(
            $product->name . ' ' . $product->short_description . ' ' . $product->orderedSlots()->map->label()->join(' ')
        ),
    ]);
    $slotCount = $products->sum(fn ($product) => $product->orderedSlots()->count());
@endphp

<x-public-layout :settings="$settings" title="Каталог программ - UnlockRental">
    <section
        class="section-shell py-16"
        x-data="{
            query: '',
            searchIndex: @js($searchIndex),
            matches(id) {
                const haystack = this.searchIndex[id] ?? '';

                return !this.query || haystack.includes(this.query.toLowerCase());
            },
            get visibleCount() {
                return Object.keys(this.searchIndex).filter((id) => this.matches(id)).length;
            },
        }"
    >
        <div class="grid gap-6 lg:grid-cols-[1.08fr_.92fr]">
            <div>
                <span class="eyebrow">Каталог программ</span>
                <h1 class="section-title mt-4">Выберите доступ по продукту, сроку и стоимости</h1>
                <p class="section-copy">
                    По каждой позиции доступны свои слоты аренды. После подтверждения оплаты заказ получает аккаунт из базы, а данные для входа становятся доступны на странице заказа.
                </p>

                <div class="mt-6 flex flex-wrap gap-2">
                    <span class="utility-pill">{{ $products->count() }} программ</span>
                    <span class="utility-pill">{{ $slotCount }} слотов аренды</span>
                    <span class="utility-pill">Ручная оплата по реквизитам</span>
                </div>
            </div>

            <div class="glass-panel p-6">
                <label class="field-label" for="catalog-search">Поиск по каталогу</label>
                <input
                    id="catalog-search"
                    x-model.trim="query"
                    type="text"
                    class="field-input"
                    placeholder="Например, Xiaomi, Samsung или FRP"
                >

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="panel-soft">
                        <p class="text-sm text-slate-400">Найдено позиций</p>
                        <p class="mt-2 text-3xl font-extrabold text-white" x-text="visibleCount"></p>
                        <p class="mt-2 text-sm text-slate-300">карточек совпадает с поиском</p>
                    </div>
                    <div class="panel-soft">
                        <p class="text-sm text-slate-400">Выдача доступа</p>
                        <p class="mt-2 text-3xl font-extrabold text-white">После оплаты</p>
                        <p class="mt-2 text-sm text-slate-300">данные появляются на сайте и уходят на email</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            @foreach ($products as $product)
                <div
                    x-show="matches(@js((string) $product->id))"
                    x-transition.opacity
                >
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>

        <div
            x-cloak
            x-show="visibleCount === 0"
            class="mt-8 muted-panel text-center text-sm leading-7 text-slate-300"
        >
            По вашему запросу ничего не найдено. Попробуйте изменить название программы или убрать часть запроса.
        </div>
    </section>
</x-public-layout>
