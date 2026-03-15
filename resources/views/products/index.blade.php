<x-public-layout :settings="$settings" title="Каталог программ - UnlockRental">
    <section class="section-shell py-16">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="eyebrow">Каталог программ</span>
                <h1 class="mt-4 text-4xl font-extrabold text-white">Выберите сервисный инструмент под нужную задачу</h1>
                <p class="mt-4 max-w-2xl text-base leading-8 text-slate-300">
                    Все позиции доступны по почасовой и помесячной аренде. После подтверждения оплаты система автоматически привяжет к заказу первый свободный аккаунт.
                </p>
            </div>
        </div>

        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            @foreach ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>
</x-public-layout>
