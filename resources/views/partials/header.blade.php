<header class="sticky top-0 z-20 flex h-20 items-center justify-between border-b border-slate-200 bg-white/95 px-5 backdrop-blur sm:px-8 lg:px-10">
    <div class="flex items-center gap-4">
        <label for="menu-toggle" class="cursor-pointer rounded-lg p-2 text-xl text-slate-600 hover:bg-slate-100 lg:hidden" aria-label="Buka menu"><i class="fas fa-bars"></i></label>
        <div><h1 class="text-lg font-bold tracking-tight text-slate-900">@yield('title', 'Dashboard')</h1></div>
    </div>
    <div class="flex items-center gap-3">
        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700">{{ Str::of(auth()->user()->name)->substr(0, 2)->upper() }}</div>
        <form action="{{ route('logout') }}" method="post">
            @csrf
            <button type="submit" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 hover:text-red-600" title="Keluar" aria-label="Keluar"><i class="fas fa-sign-out-alt"></i></button>
        </form>
    </div>
</header>
