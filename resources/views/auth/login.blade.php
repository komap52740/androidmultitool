<x-guest-layout>
    <div>
        <span class="eyebrow">Вход в кабинет</span>
        <h1 class="mt-4 text-3xl font-extrabold">Авторизация клиента</h1>
        <p class="mt-3 text-sm leading-7 text-slate-300">
            Войдите, чтобы видеть свои заказы, статусы оплаты и выданные данные для входа.
        </p>
    </div>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <label class="field-label" for="email">Email</label>
            <input id="email" class="field-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="field-label" for="password">Пароль</label>
            <input id="password" class="field-input" type="password" name="password" required autocomplete="current-password">
            @error('password')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <label for="remember_me" class="flex items-center gap-3 text-sm text-slate-300">
            <input id="remember_me" type="checkbox" class="h-4 w-4 rounded border-white/20 bg-slate-900 text-amber-400 focus:ring-amber-300/30" name="remember">
            <span>Запомнить меня</span>
        </label>

        <div class="flex flex-col gap-4 pt-2 sm:flex-row sm:items-center sm:justify-between">
            @if (Route::has('password.request'))
                <a class="text-sm text-slate-300 hover:text-white" href="{{ route('password.request') }}">
                    Не помните пароль?
                </a>
            @endif

            <button type="submit" class="cta-primary">
                Войти
            </button>
        </div>
    </form>
</x-guest-layout>
