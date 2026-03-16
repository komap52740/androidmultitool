<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $code }} - UnlockRental</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="pointer-events-none fixed inset-0 overflow-hidden">
            <div class="absolute -left-16 top-0 h-72 w-72 rounded-full bg-amber-400/10 blur-3xl"></div>
            <div class="absolute right-0 top-32 h-96 w-96 rounded-full bg-sky-400/10 blur-3xl"></div>
            <div class="absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-emerald-400/10 blur-3xl"></div>
        </div>

        <main class="section-shell relative z-10 flex min-h-screen items-center py-10">
            <div class="glass-panel mx-auto w-full max-w-4xl p-8 text-center sm:p-12">
                <p class="mono text-sm uppercase tracking-[0.24em] text-amber-200">{{ $code }}</p>
                <h1 class="mt-5 text-4xl font-extrabold text-white sm:text-5xl">{{ $title }}</h1>
                <p class="mx-auto mt-5 max-w-2xl text-base leading-8 text-slate-300">
                    {{ $message }}
                </p>

                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ url('/') }}" class="cta-primary">На главную</a>
                    <a href="{{ url('/catalog') }}" class="cta-secondary">Открыть каталог</a>
                </div>
            </div>
        </main>
    </body>
</html>
