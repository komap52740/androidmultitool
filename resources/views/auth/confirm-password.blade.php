<x-guest-layout>
    <div>
        <span class="eyebrow">Подтверждение</span>
        <h1 class="mt-4 text-3xl font-extrabold">Подтвердите пароль</h1>
        <p class="mt-3 text-sm leading-7 text-slate-300">
            Это защищённый раздел. Для продолжения введите текущий пароль от вашего аккаунта.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-5">
        @csrf

        <div>
            <label class="field-label" for="password">Пароль</label>
            <input id="password" class="field-input" type="password" name="password" required autocomplete="current-password">
            @error('password')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="cta-primary">
                Подтвердить
            </button>
        </div>
    </form>
</x-guest-layout>
