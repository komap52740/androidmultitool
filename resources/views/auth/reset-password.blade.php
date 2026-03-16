<x-guest-layout>
    <div>
        <span class="eyebrow">Новый пароль</span>
        <h1 class="mt-4 text-3xl font-extrabold">Установите новый пароль</h1>
        <p class="mt-3 text-sm leading-7 text-slate-300">
            После сохранения нового пароля вы сможете снова войти в клиентский кабинет.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label class="field-label" for="email">Почта</label>
            <input id="email" class="field-input" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="field-label" for="password">Новый пароль</label>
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

        <div class="flex justify-end pt-2">
            <button type="submit" class="cta-primary">
                Сохранить пароль
            </button>
        </div>
    </form>
</x-guest-layout>
