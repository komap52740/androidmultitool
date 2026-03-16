<x-public-layout :settings="$settings" title="Каталог программ - UnlockRental">
    <section
        class="section-shell py-16"
        x-data="{ query: '' }"
    >
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="eyebrow">Каталог программ</span>
                <h1 class="mt-4 text-4xl font-extrabold text-white">Каталог доступных программ</h1>
                <p class="mt-4 max-w-2xl text-base leading-8 text-slate-300">
                    Для каждой позиции доступны свои слоты аренды. После подтверждения оплаты заказу назначается свободный аккаунт из базы.
                </p>
            </div>

            <div class="w-full max-w-md">
                <label class="field-label" for="catalog-search">Поиск по каталогу</label>
                <input
                    id="catalog-search"
                    x-model.trim="query"
                    type="text"
                    class="field-input"
                    placeholder="Например, Xiaomi или Samsung"
                >
            </div>
        </div>

        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            @foreach ($products as $product)
                @php($searchText = \Illuminate\Support\Str::lower($product->name . ' ' . $product->short_description . ' ' . $product->orderedSlots()->map->label()->join(' ')))
                <div
                    x-show="!query || @js($searchText).includes(query.toLowerCase())"
                    x-transition.opacity
                >
                    @include('partials.product-card', ['product' => $product])
                </div>
            @endforeach
        </div>

        <div
            x-cloak
            x-show="query && !Array.from($el.previousElementSibling.children).some((item) => item.offsetParent !== null)"
            class="mt-8 muted-panel text-center text-sm text-slate-300"
        >
            По вашему запросу ничего не найдено. Попробуйте другое название программы.
        </div>
    </section>
</x-public-layout>
