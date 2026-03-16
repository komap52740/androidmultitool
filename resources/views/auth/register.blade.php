<x-guest-layout>
    <div>
        <span class="eyebrow">Регистрация</span>
        <h1 class="mt-4 text-3xl font-extrabold">Создание клиентского кабинета</h1>
        <p class="mt-3 text-sm leading-7 text-slate-300">
            Аккаунт поможет быстрее оформлять заказы и отслеживать выдачу доступа по каждому продукту.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <label class="field-label" for="name">Имя</label>
            <input id="name" class="field-input" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="field-label" for="email">Email</label>
            <input id="email" class="field-input" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="field-label" for="password">Пароль</label>
            <input id="password" class="field-input" type="password" name="password" required autocomplete="new-password">
            @error('password')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="field-label" for="password_confirmation">Подтверждение пароля</label>
            <input id="password_confirmation" class="field-input" type="password" name="password_confirmation" required autocomplete="new-password">
            @error('password_confirmation')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-4 pt-2 sm:flex-row sm:items-center sm:justify-between">
            <a class="text-sm text-slate-300 hover:text-white" href="{{ route('login') }}">
                Уже есть аккаунт?
            </a>

            <button type="submit" class="cta-primary">
                Зарегистрироваться
            </button>
        </div>
    </form>
</x-guest-layout>
