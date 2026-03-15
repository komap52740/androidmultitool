<nav x-data="{ open: false }" class="border-b border-white/10 bg-slate-950/70 backdrop-blur-xl">
    <div class="section-shell">
        <div class="flex h-16 items-center justify-between gap-6">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <x-application-logo class="text-xl" />
                </a>

                <div class="hidden items-center gap-6 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="!border-transparent !text-slate-300 hover:!text-white">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')" class="!border-transparent !text-slate-300 hover:!text-white">
                        {{ __('Catalog') }}
                    </x-nav-link>
                    @if (Auth::user()->is_admin)
                        <a href="{{ url('/admin') }}" class="text-sm font-medium text-amber-200 transition hover:text-amber-100">
                            Админка
                        </a>
                    @endif
                </div>
            </div>

            <div class="hidden items-center gap-3 sm:flex">
                <a href="{{ route('profile.edit') }}" class="rounded-full border border-white/10 px-4 py-2 text-sm font-medium text-slate-300 transition hover:border-white/20 hover:text-white">
                    {{ __('Profile') }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-full bg-amber-400 px-4 py-2 text-sm font-bold text-slate-950 transition hover:bg-amber-300">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>

            <div class="sm:hidden">
                <button @click="open = ! open" class="rounded-full border border-white/10 p-2 text-slate-200">
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div x-cloak :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-white/10 sm:hidden">
        <div class="section-shell py-4 text-sm text-slate-300">
            <div class="space-y-2">
                <a href="{{ route('dashboard') }}" class="block rounded-2xl px-4 py-3 hover:bg-white/5">Личный кабинет</a>
                <a href="{{ route('products.index') }}" class="block rounded-2xl px-4 py-3 hover:bg-white/5">Каталог</a>
                @if (Auth::user()->is_admin)
                    <a href="{{ url('/admin') }}" class="block rounded-2xl px-4 py-3 hover:bg-white/5">Админка</a>
                @endif
                <a href="{{ route('profile.edit') }}" class="block rounded-2xl px-4 py-3 hover:bg-white/5">Профиль</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full rounded-2xl px-4 py-3 text-left hover:bg-white/5">
                        Выйти
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
