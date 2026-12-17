<nav class="sticky top-0 z-40 border-b border-line bg-ink">
    <div class="container-x flex h-16 items-center justify-between gap-6">
        <div class="flex items-center gap-8">
            <a href="{{ route('home') }}" class="font-display text-xl tracking-[0.3em] text-accent">AURUM</a>
            <div class="hidden items-center gap-8 sm:flex">
                <a href="{{ route('catalog') }}" class="label-caps transition hover:text-accent">Флот</a>
                @auth
                    <a href="{{ route('bookings') }}" class="label-caps transition hover:text-accent">Мои бронирования</a>
                    @if (auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.stats') }}" class="label-caps transition hover:text-accent">Админка</a>
                    @endif
                @endauth
            </div>
        </div>
        <div class="flex items-center gap-6">
            @guest
                <a href="{{ route('login') }}" class="label-caps transition hover:text-accent">Вход</a>
                <a href="{{ route('register') }}" class="border border-accent bg-accent px-5 py-2 text-[11px] uppercase tracking-[0.2em] text-ink transition hover:bg-[#D5B36E]">Регистрация</a>
            @else
                <a href="{{ route('profile.edit') }}" class="label-caps transition hover:text-accent">{{ auth()->user()->name }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="label-caps text-muted transition hover:text-accent">Выйти</button>
                </form>
            @endguest
        </div>
    </div>
    <div class="container-x flex h-12 items-center gap-8 sm:hidden">
        <a href="{{ route('catalog') }}" class="label-caps transition hover:text-accent">Флот</a>
        @auth
            <a href="{{ route('bookings') }}" class="label-caps transition hover:text-accent">Бронирования</a>
            @if (auth()->user()->hasRole('admin'))
                <a href="{{ route('admin.stats') }}" class="label-caps transition hover:text-accent">Админка</a>
            @endif
        @endauth
    </div>
</nav>
