<x-guest-layout>
    <div>
        <span class="eyebrow">Подтверждение почты</span>
        <h1 class="mt-4 text-3xl font-extrabold">Подтвердите электронную почту</h1>
        <p class="mt-3 text-sm leading-7 text-slate-300">
            Для работы с аккаунтом нужно подтвердить почту по ссылке из письма. Если письмо не пришло, можно отправить его ещё раз.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-6 rounded-2xl border border-emerald-300/20 bg-emerald-400/10 px-4 py-3 text-sm font-medium text-emerald-100">
            Новое письмо для подтверждения уже отправлено.
        </div>
    @endif

    <div class="mt-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="cta-primary">
                Отправить ссылку повторно
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-slate-300 hover:text-white">
                Выйти из аккаунта
            </button>
        </form>
    </div>
</x-guest-layout>
