<x-guest-layout>
    <div>
        <span class="eyebrow">Сброс пароля</span>
        <h1 class="mt-4 text-3xl font-extrabold">Восстановление доступа</h1>
        <p class="mt-3 text-sm leading-7 text-slate-300">
            Укажите email, который использовался при регистрации. Мы отправим ссылку для установки нового пароля.
        </p>
    </div>

    <x-auth-session-status class="mt-6" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <label class="field-label" for="email">Email</label>
            <input id="email" class="field-input" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="cta-primary">
                Отправить ссылку
            </button>
        </div>
    </form>
</x-guest-layout>
